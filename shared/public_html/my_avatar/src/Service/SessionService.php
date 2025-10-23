<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

readonly class SessionService implements SessionServiceInterface
{
    public function __construct(private TokenStorageInterface $tokenStorage)
    {}

    /**
     * Force session log out.
     * @param SessionInterface $session
     * @return void
     */
    public function end(SessionInterface $session): void
    {
        $this->tokenStorage->setToken(null);
        $session->invalidate();
    }
}