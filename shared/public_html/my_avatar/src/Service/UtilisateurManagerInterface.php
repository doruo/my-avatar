<?php

namespace App\Service;

use App\Entity\Utilisateur;
use Symfony\Component\HttpFoundation\File\UploadedFile;

interface UtilisateurManagerInterface {
    function processNewUser(Utilisateur $user, ?string $plainPassword, ?UploadedFile $photoFile): void;
    public function processExistingUser(Utilisateur $user, ?string $previousPassword, ?string $newPassword): bool;
    public function saveUser(Utilisateur $user): void;
}