<?php

namespace App\Security;

use App\Repository\UtilisateurRepository;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\CustomUserMessageAuthenticationException;
use Symfony\Component\Security\Http\Authenticator\AbstractLoginFormAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\CsrfTokenBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;

class UtilisateurAuthenticator extends AbstractLoginFormAuthenticator
{
    public function __construct(
        private UrlGeneratorInterface $urlGenerator,
        private UtilisateurRepository $utilisateurs
    ) {
    }

    public function authenticate(Request $request): Passport
    {
        $email = strtolower(trim($request->request->getString('email')));
        $request->getSession()->set('_security.last_username', $email);

        return new Passport(
            new UserBadge($email, function (string $email) {
                $utilisateur = $this->utilisateurs->findOneBy(['email' => $email]);
                if (!$utilisateur || !$utilisateur->isActif()) {
                    throw new CustomUserMessageAuthenticationException('Identifiants invalides.');
                }

                return $utilisateur;
            }),
            new PasswordCredentials($request->request->getString('password')),
            [new CsrfTokenBadge('authenticate', $request->request->getString('_csrf_token'))]
        );
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): Response
    {
        return new RedirectResponse($this->urlGenerator->generate('app_dashboard'));
    }

    protected function getLoginUrl(Request $request): string
    {
        return $this->urlGenerator->generate('app_login');
    }
}
