<?php

namespace App\Controller;

use App\Entity\OperationPreventive;
use App\Entity\PlanPreventif;
use App\Enum\StatutEcheance;
use App\Form\OperationPreventiveType;
use App\Form\PlanPreventifType;
use App\Repository\EcheanceMaintenanceRepository;
use App\Repository\PlanPreventifRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PlanPreventifController extends AbstractController
{
    #[Route('/plans', name: 'app_plan')]
    public function liste(PlanPreventifRepository $plans): Response
    {
        return $this->render('plan/list.html.twig', ['plans' => $plans->findBy([], ['libelle' => 'ASC'])]);
    }

    #[Route('/plans/nouveau', name: 'app_plan_new', methods: ['GET', 'POST'])]
    #[Route('/plans/{id}/modifier', name: 'app_plan_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function formulaire(
        Request $request,
        PlanPreventifRepository $plans,
        EcheanceMaintenanceRepository $echeances,
        EntityManagerInterface $entityManager,
        ?int $id = null
    ): Response {
        $plan = $id === null ? new PlanPreventif() : $plans->find($id);
        if (!$plan) {
            throw $this->createNotFoundException('Plan introuvable.');
        }
        if ($id === null) {
            $plan->addOperation((new OperationPreventive())->setOrdre(1));
        }
        $frequence = $plan->getFrequenceJours();

        $form = $this->createForm(PlanPreventifType::class, $plan, ['nouveau' => $id === null]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->wrapInTransaction(function () use ($plan, $id, $frequence, $echeances, $entityManager): void {
                if ($id !== null && $plan->getFrequenceJours() !== $frequence) {
                    $aujourdhui = new \DateTimeImmutable('today');
                    foreach ($echeances->findBy(['planPreventif' => $plan, 'statut' => StatutEcheance::A_PLANIFIER]) as $echeance) {
                        if ($echeance->getDatePrevue() >= $aujourdhui) {
                            $entityManager->remove($echeance);
                        }
                    }
                    $entityManager->flush();
                }

                $entityManager->persist($plan);
                $echeances->genererEcheances($plan);
            });

            return $this->redirectToRoute('app_plan_show', ['id' => $plan->getId()]);
        }

        return $this->render('partials/formulaire.html.twig', [
            'titre' => $id === null ? 'Nouveau plan préventif' : 'Modifier le plan préventif',
            'form' => $form->createView(),
            'retour' => $id === null ? $this->generateUrl('app_plan') : $this->generateUrl('app_plan_show', ['id' => $id]),
        ]);
    }

    #[Route('/plans/{id}', name: 'app_plan_show', requirements: ['id' => '\d+'])]
    public function afficher(int $id, PlanPreventifRepository $plans, EcheanceMaintenanceRepository $echeances): Response
    {
        $plan = $plans->find($id);
        if (!$plan) {
            throw $this->createNotFoundException('Plan introuvable.');
        }

        return $this->render('plan/show.html.twig', [
            'plan' => $plan,
            'echeances' => $echeances->findBy(['planPreventif' => $plan], ['datePrevue' => 'ASC']),
        ]);
    }

    #[Route('/plans/{id}/operations/ajouter', name: 'app_plan_operation', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function ajouterOperation(
        int $id,
        Request $request,
        PlanPreventifRepository $plans,
        EntityManagerInterface $entityManager
    ): Response {
        $plan = $plans->find($id);
        if (!$plan) {
            throw $this->createNotFoundException('Plan introuvable.');
        }

        $derniere = $plan->getOperations()->last();
        $operation = (new OperationPreventive())->setOrdre($derniere ? $derniere->getOrdre() + 1 : 1);
        $operation->setPlanPreventif($plan);
        $form = $this->createForm(OperationPreventiveType::class, $operation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($operation);
            $entityManager->flush();
            return $this->redirectToRoute('app_plan_show', ['id' => $id]);
        }

        return $this->render('partials/formulaire.html.twig', [
            'titre' => 'Ajouter une opération préventive',
            'form' => $form->createView(),
            'retour' => $this->generateUrl('app_plan_show', ['id' => $id]),
        ]);
    }
}
