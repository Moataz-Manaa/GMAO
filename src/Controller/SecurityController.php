<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Enum\RoleUtilisateur;
use App\Form\UtilisateurType;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route('/connexion', name: 'app_login', methods: ['GET', 'POST'])]
    public function login(Request $request, AuthenticationUtils $authentication, UtilisateurRepository $utilisateurs): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_dashboard');
        }

        return $this->render('security/login.html.twig', [
            'email' => $authentication->getLastUsername(),
            'erreur' => $authentication->getLastAuthenticationError(),
            'installation' => in_array($request->getClientIp(), ['127.0.0.1', '::1'], true) && $utilisateurs->count([]) === 0,
        ]);
    }

    #[Route('/installation', name: 'app_installation', methods: ['GET', 'POST'])]
    public function installation(
        Request $request,
        UtilisateurRepository $utilisateurs,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $hasher
    ): Response {
        if (!in_array($request->getClientIp(), ['127.0.0.1', '::1'], true) || $utilisateurs->count([]) !== 0) {
            return $this->redirectToRoute('app_login');
        }

        $utilisateur = (new Utilisateur())->setRole(RoleUtilisateur::ADMIN);
        $form = $this->createForm(UtilisateurType::class, $utilisateur, ['gerer_roles' => false]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $utilisateur->setMotDePasseHash($hasher->hashPassword($utilisateur, $form->get('motDePasse')->getData()));
            if ($utilisateurs->count([]) !== 0) {
                return $this->redirectToRoute('app_login');
            }
            $entityManager->persist($utilisateur);
            $entityManager->flush();

            $this->addFlash('succes', 'Compte administrateur créé. Vous pouvez vous connecter.');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('partials/formulaire.html.twig', [
            'titre' => 'Créer le premier administrateur',
            'form' => $form->createView(),
            'retour' => $this->generateUrl('app_login'),
        ]);
    }

    #[Route('/deconnexion', name: 'app_logout', methods: ['POST'])]
    public function logout(): void
    {
    }
}
