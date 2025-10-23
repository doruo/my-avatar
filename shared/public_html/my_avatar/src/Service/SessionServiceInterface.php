<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\Session\SessionInterface;

/**
 * Service for handling user sessions.
 */
interface SessionServiceInterface
{
    /**
     * Force session log out.
     * @param SessionInterface $session
     * @return void
     */
    public function end(SessionInterface $session): void;
}