<?php

namespace App\Controller;

use App\Entity\ControleOperation;
use App\Entity\Intervention;
use App\Entity\Notification;
use App\Enum\Criticite;
use App\Enum\EtatEquipement;
use App\Enum\PrioriteIntervention;
use App\Enum\ResultatControle;
use App\Enum\RoleUtilisateur;
use App\Enum\StatutEcheance;
use App\Enum\StatutIntervention;
use App\Enum\TypeIntervention;
use App\Enum\TypeNotification;
use App\Form\ControleOperationType;
use App\Form\InterventionType;
use App\Form\RapportInterventionType;
use App\Repository\ConsommationPieceRepository;
use App\Repository\ControleOperationRepository;
use App\Repository\DemandePieceRepository;
use App\Repository\EcheanceMaintenanceRepository;
use App\Repository\InterventionRepository;
use App\Repository\PanneRepository;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class InterventionController extends AbstractController
{
    #[Route('/interventions', name: 'app_intervention')]
    public function liste(InterventionRepository $interventions): Response
    {
        $this->autoriserMaintenanceOuTechnicien();
        $criteres = $this->isGranted('ROLE_TECHNICIEN') ? ['technicien' => $this->getUser()] : [];

        return $this->render('intervention/list.html.twig', [
            'interventions' => $interventions->findBy($criteres, ['datePrevue' => 'DESC']),
        ]);
    }

    #[Route('/interventions/panne/{id}/nouvelle', name: 'app_intervention_corrective', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    #[Route('/interventions/echeance/{id}/nouvelle', name: 'app_intervention_preventive', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function nouvelle(
        int $id,
        Request $request,
        PanneRepository $pannes,
        EcheanceMaintenanceRepository $echeances,
        InterventionRepository $interventions,
        UtilisateurRepository $utilisateurs,
        EntityManagerInterface $entityManager
    ): Response {
        $this->autoriserMaintenance();
        $intervention = (new Intervention())->setReference('INT-' . strtoupper(bin2hex(random_bytes(5))));

        if ($request->attributes->get('_route') === 'app_intervention_corrective') {
            $panne = $pannes->find($id);
            if (!$panne) {
                throw $this->createNotFoundException('Panne introuvable.');
            }
            if ($panne->getRemiseEnService()) {
                throw $this->createAccessDeniedException('Cette panne est déjà résolue.');
            }
            $intervention
                ->setPanne($panne)
                ->setEquipement($panne->getEquipement())
                ->setType(TypeIntervention::CORRECTIVE)
                ->setDatePrevue(new \DateTimeImmutable())
                ->setPriorite($panne->getCriticite() === Criticite::CRITIQUE ? PrioriteIntervention::URGENTE : PrioriteIntervention::HAUTE);
            $retour = $this->generateUrl('app_panne_show', ['id' => $id]);
        } else {
            $echeance = $echeances->find($id);
            if (!$echeance) {
                throw $this->createNotFoundException('Échéance introuvable.');
            }
            $existante = $interventions->findOneBy(['echeanceMaintenance' => $echeance]);
            if ($existante) {
                return $this->redirectToRoute('app_intervention_show', ['id' => $existante->getId()]);
            }
            $plan = $echeance->getPlanPreventif();
            if (!$plan->isActif() || $echeance->getStatut() !== StatutEcheance::A_PLANIFIER) {
                throw $this->createAccessDeniedException('Cette échéance ne peut plus être planifiée.');
            }

            $intervention
                ->setEcheanceMaintenance($echeance)
                ->setEquipement($plan->getEquipement())
                ->setType(TypeIntervention::PREVENTIVE)
                ->setDatePrevue($echeance->getDatePrevue()->setTime(8, 0));
            foreach ($plan->getOperations() as $operation) {
                $controle = (new ControleOperation())->setLibelleOperation($operation->getDescription());
                $intervention->addControle($controle);
            }
            $retour = $this->generateUrl('app_plan_show', ['id' => $plan->getId()]);
        }

        $techniciens = $utilisateurs->findBy(['role' => RoleUtilisateur::TECHNICIEN, 'actif' => true], ['nom' => 'ASC']);
        $form = $this->createForm(InterventionType::class, $intervention, ['techniciens' => $techniciens]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if (!$intervention->getTechnicien()) {
                $form->get('technicien')->addError(new FormError('Sélectionnez un technicien.'));
            } else {
                if ($echeance = $intervention->getEcheanceMaintenance()) {
                    $echeance->setStatut(StatutEcheance::PLANIFIEE);
                }
                $notification = (new Notification())
                    ->setMessage('Intervention ' . $intervention->getReference() . ' (' . $intervention->getPriorite()->value
                        . ') sur ' . $intervention->getEquipement()->getCode() . '.')
                    ->setType($intervention->getPriorite() === PrioriteIntervention::URGENTE ? TypeNotification::ALERTE : TypeNotification::INFORMATION)
                    ->setDestinataire($intervention->getTechnicien());
                $entityManager->persist($intervention);
                $entityManager->persist($notification);
                $entityManager->flush();

                return $this->redirectToRoute('app_intervention_show', ['id' => $intervention->getId()]);
            }
        }

        return $this->render('partials/formulaire.html.twig', [
            'titre' => 'Nouvelle intervention ' . strtolower($intervention->getType()->value),
            'description' => $intervention->getEquipement()->getCode() . ' · ' . $intervention->getEquipement()->getNom(),
            'form' => $form->createView(),
            'retour' => $retour,
        ]);
    }

    #[Route('/interventions/{id}', name: 'app_intervention_show', requirements: ['id' => '\d+'])]
    public function afficher(
        int $id,
        InterventionRepository $interventions,
        DemandePieceRepository $demandes,
        ConsommationPieceRepository $consommations
    ): Response {
        $intervention = $this->trouver($id, $interventions);

        return $this->render('intervention/show.html.twig', [
            'intervention' => $intervention,
            'demandes' => $demandes->findBy(['intervention' => $intervention]),
            'consommations' => $consommations->findBy(['intervention' => $intervention]),
        ]);
    }

    #[Route('/interventions/{id}/rapport', name: 'app_intervention_rapport', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function rapport(
        int $id,
        Request $request,
        InterventionRepository $interventions,
        EntityManagerInterface $entityManager
    ): Response {
        $intervention = $this->trouver($id, $interventions);
        $this->autoriserRapport($intervention);
        $form = $this->createForm(RapportInterventionType::class, $intervention);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            return $this->redirectToRoute('app_intervention_show', ['id' => $id]);
        }

        return $this->render('partials/formulaire.html.twig', [
            'titre' => 'Rapport ' . $intervention->getReference(),
            'form' => $form->createView(),
            'retour' => $this->generateUrl('app_intervention_show', ['id' => $id]),
        ]);
    }

    #[Route('/interventions/controles/{id}', name: 'app_intervention_controle', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function controle(
        int $id,
        Request $request,
        ControleOperationRepository $controles,
        EntityManagerInterface $entityManager
    ): Response {
        $controle = $controles->find($id);
        if (!$controle) {
            throw $this->createNotFoundException('Opération introuvable.');
        }
        $intervention = $controle->getIntervention();
        $this->autoriserRapport($intervention);
        $form = $this->createForm(ControleOperationType::class, $controle);
        $form->handleRequest($request);
        $retour = $this->generateUrl('app_intervention_show', ['id' => $intervention->getId()]);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            return $this->redirect($retour);
        }

        return $this->render('partials/formulaire.html.twig', [
            'titre' => 'Vérifier une opération',
            'description' => $controle->getLibelleOperation(),
            'form' => $form->createView(),
            'retour' => $retour,
        ]);
    }

    #[Route('/interventions/{id}/{action}', name: 'app_intervention_statut', requirements: ['id' => '\d+', 'action' => 'commencer|terminer|cloturer'], methods: ['POST'])]
    public function changerStatut(
        int $id,
        string $action,
        Request $request,
        InterventionRepository $interventions,
        EcheanceMaintenanceRepository $echeances,
        PanneRepository $pannes,
        UtilisateurRepository $utilisateurs,
        EntityManagerInterface $entityManager
    ): Response {
        $intervention = $this->trouver($id, $interventions);
        if (!$this->isCsrfTokenValid($action . '_intervention_' . $id, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $date = new \DateTimeImmutable();
        $echeance = $intervention->getEcheanceMaintenance();

        if ($action === 'commencer') {
            if (!$this->isGranted('ROLE_TECHNICIEN') || $intervention->getStatut() !== StatutIntervention::PLANIFIEE) {
                throw $this->createAccessDeniedException();
            }
            $intervention->setStatut(StatutIntervention::EN_COURS)->setDateDebut($date);
        } elseif ($action === 'terminer') {
            $this->autoriserRapport($intervention);
            if ($intervention->getTempsPasseMinutes() === null || !$intervention->getActionsRealisees()) {
                $this->addFlash('erreur', 'Renseignez les actions réalisées et le temps passé dans le rapport.');
                return $this->redirectToRoute('app_intervention_show', ['id' => $id]);
            }
            foreach ($intervention->getControles() as $controle) {
                if ($controle->getResultat() === ResultatControle::NON_VERIFIE) {
                    $this->addFlash('erreur', 'Vérifiez toutes les opérations avant de terminer.');
                    return $this->redirectToRoute('app_intervention_show', ['id' => $id]);
                }
            }
            $intervention->setStatut(StatutIntervention::TERMINEE)->setDateFin($date);
            foreach ($utilisateurs->findBy(['role' => RoleUtilisateur::RESPONSABLE_MAINTENANCE, 'actif' => true]) as $responsable) {
                $entityManager->persist((new Notification())
                    ->setMessage('Intervention ' . $intervention->getReference() . ' terminée. Le rapport est à valider.')
                    ->setDestinataire($responsable));
            }
        } else {
            $this->autoriserMaintenance();
            if ($intervention->getStatut() !== StatutIntervention::TERMINEE) {
                throw $this->createAccessDeniedException();
            }
            $intervention->setStatut(StatutIntervention::CLOTUREE)->setDateCloture($date);
            if ($echeance) {
                $echeance->setStatut(StatutEcheance::REALISEE);
                $echeances->genererEcheances($echeance->getPlanPreventif());
            }
            if ($panne = $intervention->getPanne()) {
                if (!$panne->getRemiseEnService()) {
                    $panne->setRemiseEnService(max($panne->getDateSignalement(), $intervention->getDateFin() ?? $date));
                    $equipement = $panne->getEquipement();
                    if ($equipement->getEtat() === EtatEquipement::EN_PANNE && $pannes->count(['equipement' => $equipement, 'remiseEnService' => null]) === 1) {
                        $equipement->setEtat(EtatEquipement::EN_SERVICE);
                    }
                }
            }
        }

        $entityManager->flush();
        return $this->redirectToRoute('app_intervention_show', ['id' => $id]);
    }

    private function trouver(int $id, InterventionRepository $interventions): Intervention
    {
        $this->autoriserMaintenanceOuTechnicien();
        $intervention = $interventions->find($id);
        if (!$intervention || ($this->isGranted('ROLE_TECHNICIEN') && $intervention->getTechnicien() !== $this->getUser())) {
            throw $this->createNotFoundException('Intervention introuvable.');
        }

        return $intervention;
    }

    private function autoriserRapport(Intervention $intervention): void
    {
        if (!$this->isGranted('ROLE_TECHNICIEN') || $intervention->getTechnicien() !== $this->getUser()
            || $intervention->getStatut() !== StatutIntervention::EN_COURS) {
            throw $this->createAccessDeniedException();
        }
    }

    private function autoriserMaintenance(): void
    {
        if (!$this->isGranted('ROLE_ADMIN') && !$this->isGranted('ROLE_RESPONSABLE_MAINTENANCE')) {
            throw $this->createAccessDeniedException();
        }
    }

    private function autoriserMaintenanceOuTechnicien(): void
    {
        if (!$this->isGranted('ROLE_TECHNICIEN')) {
            $this->autoriserMaintenance();
        }
    }
}
