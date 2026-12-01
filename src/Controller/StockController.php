<?php

namespace App\Controller;

use App\Entity\MouvementStock;
use App\Entity\PieceRechange;
use App\Enum\TypeMouvementStock;
use App\Form\MouvementStockType;
use App\Form\PieceRechangeType;
use App\Repository\MouvementStockRepository;
use App\Repository\PieceRechangeRepository;
use Doctrine\DBAL\LockMode;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class StockController extends AbstractController
{
    #[Route('/pieces', name: 'app_piece')]
    public function pieces(PieceRechangeRepository $pieces): Response
    {
        return $this->render('stock/pieces.html.twig', ['pieces' => $pieces->findBy([], ['designation' => 'ASC'])]);
    }

    #[Route('/pieces/nouvelle', name: 'app_piece_new', methods: ['GET', 'POST'])]
    #[Route('/pieces/{id}/modifier', name: 'app_piece_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function formulairePiece(
        Request $request,
        PieceRechangeRepository $pieces,
        EntityManagerInterface $entityManager,
        ?int $id = null
    ): Response {
        $piece = $id === null ? new PieceRechange() : $pieces->find($id);
        if (!$piece) {
            throw $this->createNotFoundException('Pièce introuvable.');
        }

        $form = $this->createForm(PieceRechangeType::class, $piece);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($piece);
            $entityManager->flush();
            return $this->redirectToRoute('app_piece');
        }

        return $this->render('partials/formulaire.html.twig', [
            'titre' => $id === null ? 'Nouvelle pièce de rechange' : 'Modifier une pièce de rechange',
            'form' => $form->createView(),
            'retour' => $this->generateUrl('app_piece'),
        ]);
    }

    #[Route('/pieces/{id}/entree', name: 'app_piece_entree', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function entree(
        int $id,
        Request $request,
        PieceRechangeRepository $pieces,
        EntityManagerInterface $entityManager
    ): Response {
        $piece = $pieces->find($id);
        if (!$piece) {
            throw $this->createNotFoundException('Pièce introuvable.');
        }

        $mouvement = (new MouvementStock())
            ->setPieceRechange($piece)
            ->setEnregistrePar($this->getUser())
            ->setType(TypeMouvementStock::ENTREE);
        $form = $this->createForm(MouvementStockType::class, $mouvement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $enregistre = $entityManager->wrapInTransaction(function () use ($piece, $mouvement, $entityManager): bool {
                $entityManager->refresh($piece, LockMode::PESSIMISTIC_WRITE);
                $total = $piece->getQuantiteStock() + $mouvement->getQuantite();
                if ($total > 2147483647) {
                    return false;
                }
                $piece->setQuantiteStock($total);
                $entityManager->persist($mouvement);
                return true;
            });
            if ($enregistre) {
                return $this->redirectToRoute('app_mouvement');
            }
            $form->get('quantite')->addError(new FormError('Cette quantité dépasse la capacité du stock.'));
        }

        return $this->render('partials/formulaire.html.twig', [
            'titre' => 'Enregistrer une entrée de stock',
            'description' => $piece->getReference() . ' · ' . $piece->getDesignation(),
            'form' => $form->createView(),
            'retour' => $this->generateUrl('app_piece'),
        ]);
    }

    #[Route('/mouvements', name: 'app_mouvement')]
    public function mouvements(MouvementStockRepository $mouvements): Response
    {
        return $this->render('stock/mouvements.html.twig', [
            'mouvements' => $mouvements->findBy([], ['dateMouvement' => 'DESC', 'id' => 'DESC']),
        ]);
    }
}
