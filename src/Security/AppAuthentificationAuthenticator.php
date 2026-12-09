<?php

namespace App\Security;

use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;

class AppAuthentificationAuthenticator extends AbstractAppLoginFormAuthenticator
{
    public const LOGIN_ROUTE = 'app_login';

    protected function getLoginRoute(): string
    {
        return self::LOGIN_ROUTE;
    }

    protected function getSuccessRoute(TokenInterface $token): string
    {
        return $this->isAdmin($token) ? 'admin' : 'app_home';
    }

    protected function shouldRedirectToTargetPath(string $targetPath, TokenInterface $token): bool
    {
        return !$this->isAdminTargetPath($targetPath) || $this->isAdmin($token);
    }

    private function isAdmin(TokenInterface $token): bool
    {
        $user = $token->getUser();

        return $user instanceof User && in_array('ROLE_ADMIN', $user->getRoles(), true);
    }
}
