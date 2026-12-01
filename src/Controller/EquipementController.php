<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Equipement;
use App\Entity\Intervention;
use App\Entity\Panne;
use App\Entity\PlanPreventif;
use App\Repository\EquipementRepository;
use App\Repository\InterventionRepository;
use App\Repository\PanneRepository;
use App\Repository\ConsommationPieceRepository;
use App\Form\EquipementType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\DBAL\Exception\ForeignKeyConstraintViolationException;
use App\Form\SearchEquipementType;
final class EquipementController extends AbstractController
{
    #[Route('/equipements', name: 'app_equipement')]
    public function listeEquipements(EquipementRepository $repository): Response
    {
        $equipements = $repository->findAll();

        return $this->render('equipement/list.html.twig', [
            'equipements' => $equipements,
        ]);
    }

    #[Route('/equipements/nouveau', name: 'app_equipement_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $equipement = new Equipement();

        $form = $this->createForm(EquipementType::class, $equipement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($equipement);
            $entityManager->flush();
            return $this->redirectToRoute('app_equipement');
        }

        return $this->render('equipement/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/equipements/{id}/supprimer', name: 'app_equipement_confirm_delete', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function confirmerSuppression(int $id, EquipementRepository $repository): Response
    {
        $equipement = $repository->find($id);
        if ($equipement === null) {
            throw $this->createNotFoundException('Équipement introuvable.');
        }

        return $this->render('equipement/delete.html.twig', ['equipement' => $equipement]);
    }

    #[Route('/equipements/{id}/supprimer', name: 'app_equipement_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(
        int $id,
        Request $request,
        EquipementRepository $repository,
        EntityManagerInterface $entityManager
    ): Response {
        $equipement = $repository->find($id);

        if ($equipement === null) {
            throw $this->createNotFoundException('Équipement introuvable.');
        }

        if (!$this->isCsrfTokenValid('delete_equipement_' . $id, $request->request->getString('_token'))) {
            throw $this->createAccessDeniedException('Jeton de sécurité invalide.');
        }

        $critere = ['equipement' => $equipement];
        if ($entityManager->getRepository(Panne::class)->count($critere)
            || $entityManager->getRepository(PlanPreventif::class)->count($critere)
            || $entityManager->getRepository(Intervention::class)->count($critere)) {
            $this->addFlash('erreur', 'Cet équipement est lié à des données de maintenance.');
            return $this->redirectToRoute('app_equipement');
        }

        try {
            $entityManager->remove($equipement);
            $entityManager->flush();
        } catch (ForeignKeyConstraintViolationException) {
            $this->addFlash('erreur', 'Cet équipement est lié à des données de maintenance.');
        }

        return $this->redirectToRoute('app_equipement');
    }

    #[Route('/equipements/{id}/modifier', name: 'app_equipement_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(
        int $id,
        Request $request,
        EquipementRepository $repository,
        EntityManagerInterface $entityManager
    ): Response {
        $equipement = $repository->find($id);

        if ($equipement === null) {
            throw $this->createNotFoundException('Équipement introuvable.');
        }

        $form = $this->createForm(EquipementType::class, $equipement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            return $this->redirectToRoute('app_equipement');
        }

        return $this->render('equipement/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/equipements/rechercher', name: 'app_equipement_search', methods: ['GET', 'POST'])]
    public function search(Request $request, EquipementRepository $repository): Response
    {
        $form = $this->createForm(SearchEquipementType::class);
        $form->handleRequest($request);

        $equipements = null;

        if ($form->isSubmitted() && $form->isValid()) {
            $donnees = $form->getData();
            $motCle = trim($donnees['nom'] ?? '');
            $etat = $donnees['etat'] ?? null;

            if ($motCle !== '' || $etat !== null) {
                $equipements = $repository->searchByNom($motCle, $etat?->value);
            }
        }

        return $this->render('equipement/search.html.twig', [
            'form' => $form->createView(),
            'equipements' => $equipements,
        ]);
    }

    #[Route('/equipements/{id}', name: 'app_equipement_show', requirements: ['id' => '\d+'])]
    public function show(
        int $id,
        EquipementRepository $repository,
        PanneRepository $pannes,
        InterventionRepository $interventions,
        ConsommationPieceRepository $consommations
    ): Response {
        $equipement = $repository->find($id);
        if ($equipement === null) {
            throw $this->createNotFoundException('Équipement introuvable.');
        }

        $historique = $interventions->findBy(['equipement' => $equipement], ['datePrevue' => 'DESC']);
        $piecesUtilisees = [];
        foreach ($historique as $intervention) {
            $piecesUtilisees[$intervention->getId()] = $consommations->findBy(['intervention' => $intervention]);
        }

        return $this->render('equipement/show.html.twig', [
            'equipement' => $equipement,
            'pannes' => $pannes->findBy(['equipement' => $equipement], ['dateSignalement' => 'DESC']),
            'interventions' => $historique,
            'consommations' => $piecesUtilisees,
        ]);
    }
}
