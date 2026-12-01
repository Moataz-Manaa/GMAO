<?php

namespace App\Controller;

use App\Entity\ConsommationPiece;
use App\Entity\DemandePiece;
use App\Entity\Intervention;
use App\Entity\MouvementStock;
use App\Entity\Notification;
use App\Enum\RoleUtilisateur;
use App\Enum\StatutDemandePiece;
use App\Enum\StatutIntervention;
use App\Enum\TypeMouvementStock;
use App\Enum\TypeNotification;
use App\Form\ConsommationPieceType;
use App\Form\DemandePieceType;
use App\Repository\ConsommationPieceRepository;
use App\Repository\DemandePieceRepository;
use App\Repository\InterventionRepository;
use App\Repository\UtilisateurRepository;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DemandePieceController extends AbstractController
{
    #[Route('/demandes', name: 'app_demande')]
    public function liste(DemandePieceRepository $demandes): Response
    {
        $this->autoriserStock();

        return $this->render('stock/demandes.html.twig', [
            'demandes' => $demandes->findBy([], ['dateDemande' => 'DESC', 'id' => 'DESC']),
        ]);
    }

    #[Route('/interventions/{id}/demander-piece', name: 'app_demande_new', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function nouvelle(
        int $id,
        Request $request,
        InterventionRepository $interventions,
        UtilisateurRepository $utilisateurs,
        EntityManagerInterface $entityManager
    ): Response {
        $intervention = $this->interventionEnCours($id, $interventions);
        $demande = (new DemandePiece())
            ->setReference('DEM-' . strtoupper(bin2hex(random_bytes(5))))
            ->setIntervention($intervention)
            ->setDemandeur($this->getUser());
        $form = $this->createForm(DemandePieceType::class, $demande);
        $form->handleRequest($request);
        $retour = $this->generateUrl('app_intervention_show', ['id' => $id]);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($demande);
            foreach ($utilisateurs->findBy(['role' => RoleUtilisateur::RESPONSABLE_STOCK, 'actif' => true]) as $responsable) {
                $entityManager->persist((new Notification())
                    ->setMessage('Demande de pièce ' . $demande->getReference() . ' pour ' . $intervention->getReference() . '.')
                    ->setDestinataire($responsable));
            }
            $entityManager->flush();
            return $this->redirect($retour);
        }

        return $this->render('partials/formulaire.html.twig', [
            'titre' => 'Demander une pièce',
            'description' => $intervention->getReference(),
            'form' => $form->createView(),
            'retour' => $retour,
        ]);
    }

    #[Route('/demandes/{id}/{action}', name: 'app_demande_traiter', requirements: ['id' => '\d+', 'action' => 'valider|refuser'], methods: ['POST'])]
    public function traiter(
        int $id,
        string $action,
        Request $request,
        DemandePieceRepository $demandes,
        EntityManagerInterface $entityManager
    ): Response {
        $this->autoriserStock();
        if (!$this->isCsrfTokenValid($action . '_demande_' . $id, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $demande = $demandes->find($id);
        if (!$demande) {
            throw $this->createNotFoundException('Demande introuvable.');
        }

        $erreur = $entityManager->wrapInTransaction(function () use ($demande, $action, $entityManager): ?string {
            $entityManager->refresh($demande, LockMode::PESSIMISTIC_WRITE);
            if ($demande->getStatut() !== StatutDemandePiece::EN_ATTENTE) {
                return 'Cette demande a déjà été traitée.';
            }

            if ($action === 'valider') {
                $intervention = $demande->getIntervention();
                $entityManager->refresh($intervention, LockMode::PESSIMISTIC_WRITE);
                if ($intervention->getStatut() !== StatutIntervention::EN_COURS) {
                    return 'Cette intervention est terminée. La demande peut être refusée.';
                }
                $piece = $demande->getPieceRechange();
                $entityManager->refresh($piece, LockMode::PESSIMISTIC_WRITE);
                $quantite = $demande->getQuantiteDemandee();
                if ($quantite > $piece->getQuantiteStock()) {
                    return 'Stock insuffisant pour valider cette demande.';
                }
                $piece->setQuantiteStock($piece->getQuantiteStock() - $quantite);
                $demande->setStatut(StatutDemandePiece::VALIDEE);
                $entityManager->persist((new MouvementStock())
                    ->setType(TypeMouvementStock::SORTIE)
                    ->setQuantite($quantite)
                    ->setMotif('Maintenance · ' . $intervention->getReference())
                    ->setPieceRechange($piece)
                    ->setEnregistrePar($this->getUser())
                    ->setDemandePiece($demande));
            } else {
                $demande->setStatut(StatutDemandePiece::REFUSEE);
            }

            $demande->setDateTraitement(new \DateTimeImmutable());
            $notification = (new Notification())
                ->setMessage($action === 'valider'
                    ? 'Pièce disponible pour la demande ' . $demande->getReference() . '.'
                    : 'Demande de pièce ' . $demande->getReference() . ' refusée.')
                ->setType($action === 'valider' ? TypeNotification::SUCCES : TypeNotification::INFORMATION)
                ->setDestinataire($demande->getDemandeur());
            $entityManager->persist($notification);
            return null;
        });
        $this->addFlash($erreur ? 'erreur' : 'succes', $erreur ?? 'Demande traitée.');

        return $this->redirectToRoute('app_demande');
    }

    #[Route('/interventions/{id}/utiliser-piece', name: 'app_consommation_new', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function utiliser(
        int $id,
        Request $request,
        InterventionRepository $interventions,
        DemandePieceRepository $demandes,
        ConsommationPieceRepository $consommations,
        EntityManagerInterface $entityManager
    ): Response {
        $intervention = $this->interventionEnCours($id, $interventions);
        $retour = $this->generateUrl('app_intervention_show', ['id' => $id]);
        $validees = $demandes->findBy(['intervention' => $intervention, 'statut' => StatutDemandePiece::VALIDEE]);
        $pieces = [];
        foreach ($validees as $demande) {
            $piece = $demande->getPieceRechange();
            $pieces[$piece->getId()] = $piece;
        }

        $consommation = (new ConsommationPiece())->setIntervention($intervention);
        $form = $this->createForm(ConsommationPieceType::class, $consommation, ['pieces' => array_values($pieces)]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $erreur = $entityManager->wrapInTransaction(function () use ($consommation, $intervention, $demandes, $consommations, $entityManager): ?string {
                $entityManager->refresh($intervention, LockMode::PESSIMISTIC_WRITE);
                if ($intervention->getStatut() !== StatutIntervention::EN_COURS) {
                    return 'Cette intervention est terminée.';
                }
                $piece = $consommation->getPieceRechange();
                $quantiteRestante = 0;
                foreach ($demandes->findBy(['intervention' => $intervention, 'pieceRechange' => $piece, 'statut' => StatutDemandePiece::VALIDEE]) as $demande) {
                    $quantiteRestante += $demande->getQuantiteDemandee();
                }
                foreach ($consommations->findBy(['intervention' => $intervention, 'pieceRechange' => $piece]) as $utilisee) {
                    $quantiteRestante -= $utilisee->getQuantiteUtilisee();
                }
                if ($consommation->getQuantiteUtilisee() > $quantiteRestante) {
                    return 'Quantité encore disponible pour cette intervention : ' . $quantiteRestante . '.';
                }
                $consommation->setCoutUnitaire($piece->getCoutUnitaire());
                $entityManager->persist($consommation);
                return null;
            });
            if ($erreur === null) {
                return $this->redirect($retour);
            }
            $form->get('quantiteUtilisee')->addError(new FormError($erreur));
        }

        return $this->render('partials/formulaire.html.twig', [
            'titre' => 'Enregistrer une pièce utilisée',
            'description' => $pieces ? $intervention->getReference() : 'Aucune demande de pièce validée pour cette intervention.',
            'form' => $form->createView(),
            'retour' => $retour,
        ]);
    }

    private function autoriserStock(): void
    {
        if (!$this->isGranted('ROLE_ADMIN') && !$this->isGranted('ROLE_RESPONSABLE_STOCK')) {
            throw $this->createAccessDeniedException();
        }
    }

    private function interventionEnCours(int $id, InterventionRepository $interventions): Intervention
    {
        $this->denyAccessUnlessGranted('ROLE_TECHNICIEN');
        $intervention = $interventions->findOneBy(['id' => $id, 'technicien' => $this->getUser()]);
        if (!$intervention) {
            throw $this->createNotFoundException('Intervention introuvable.');
        }
        if ($intervention->getStatut() !== StatutIntervention::EN_COURS) {
            throw $this->createAccessDeniedException();
        }

        return $intervention;
    }
}
