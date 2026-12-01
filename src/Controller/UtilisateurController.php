<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\UtilisateurType;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class UtilisateurController extends AbstractController
{
    #[Route('/utilisateurs', name: 'app_utilisateur')]
    public function liste(UtilisateurRepository $utilisateurs): Response
    {
        return $this->render('utilisateur/list.html.twig', [
            'utilisateurs' => $utilisateurs->findBy([], ['nom' => 'ASC']),
        ]);
    }

    #[Route('/utilisateurs/nouveau', name: 'app_utilisateur_new', methods: ['GET', 'POST'])]
    #[Route('/utilisateurs/{id}/modifier', name: 'app_utilisateur_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function formulaire(
        Request $request,
        UtilisateurRepository $utilisateurs,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $hasher,
        ?int $id = null
    ): Response {
        $utilisateur = $id === null ? new Utilisateur() : $utilisateurs->find($id);
        if (!$utilisateur) {
            throw $this->createNotFoundException('Utilisateur introuvable.');
        }

        $form = $this->createForm(UtilisateurType::class, $utilisateur, [
            'nouveau' => $id === null,
            'gerer_roles' => $utilisateur !== $this->getUser(),
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $motDePasse = $form->get('motDePasse')->getData();
            if ($motDePasse !== null && $motDePasse !== '') {
                $utilisateur->setMotDePasseHash($hasher->hashPassword($utilisateur, $motDePasse));
            }

            $entityManager->persist($utilisateur);
            $entityManager->flush();
            return $this->redirectToRoute('app_utilisateur');
        }

        return $this->render('partials/formulaire.html.twig', [
            'titre' => $id === null ? 'Nouvel utilisateur' : 'Modifier un utilisateur',
            'form' => $form->createView(),
            'retour' => $this->generateUrl('app_utilisateur'),
        ]);
    }
}
