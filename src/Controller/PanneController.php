<?php

namespace App\Controller;

use App\Entity\Notification;
use App\Entity\Panne;
use App\Enum\EtatEquipement;
use App\Enum\RoleUtilisateur;
use App\Enum\TypeNotification;
use App\Form\PanneType;
use App\Repository\InterventionRepository;
use App\Repository\PanneRepository;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PanneController extends AbstractController
{
    #[Route('/pannes', name: 'app_panne')]
    public function liste(PanneRepository $pannes): Response
    {
        return $this->render('panne/list.html.twig', [
            'pannes' => $pannes->findBy([], ['dateSignalement' => 'DESC']),
        ]);
    }

    #[Route('/pannes/nouvelle', name: 'app_panne_new', methods: ['GET', 'POST'])]
    public function nouvelle(
        Request $request,
        UtilisateurRepository $utilisateurs,
        EntityManagerInterface $entityManager
    ): Response {
        $panne = (new Panne())
            ->setReference('P-' . strtoupper(bin2hex(random_bytes(5))))
            ->setDeclareePar($this->getUser());
        $form = $this->createForm(PanneType::class, $panne);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if ($panne->getDebutArret() && $panne->getDebutArret() > $panne->getDateSignalement()) {
                $form->get('debutArret')->addError(new FormError('Le début de l’arrêt doit précéder le signalement.'));
            } else {
                $panne->getEquipement()->setEtat(EtatEquipement::EN_PANNE);
                $entityManager->persist($panne);
                foreach ($utilisateurs->findBy(['role' => RoleUtilisateur::RESPONSABLE_MAINTENANCE, 'actif' => true]) as $responsable) {
                    $notification = (new Notification())
                        ->setMessage('Panne ' . $panne->getReference() . ' signalée sur ' . $panne->getEquipement()->getCode() . '.')
                        ->setType(TypeNotification::ALERTE)
                        ->setDestinataire($responsable);
                    $entityManager->persist($notification);
                }
                $entityManager->flush();

                return $this->redirectToRoute('app_panne_show', ['id' => $panne->getId()]);
            }
        }

        return $this->render('partials/formulaire.html.twig', [
            'titre' => 'Déclarer une panne',
            'form' => $form->createView(),
            'retour' => $this->generateUrl('app_panne'),
        ]);
    }

    #[Route('/pannes/{id}', name: 'app_panne_show', requirements: ['id' => '\d+'])]
    public function afficher(int $id, PanneRepository $pannes, InterventionRepository $interventions): Response
    {
        $panne = $pannes->find($id);
        if (!$panne) {
            throw $this->createNotFoundException('Panne introuvable.');
        }

        return $this->render('panne/show.html.twig', [
            'panne' => $panne,
            'interventions' => $interventions->findBy(['panne' => $panne], ['datePrevue' => 'DESC']),
        ]);
    }
}
