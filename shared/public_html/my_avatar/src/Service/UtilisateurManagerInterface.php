<?php

namespace App\Service;

use App\Entity\Utilisateur;
use Symfony\Component\HttpFoundation\File\UploadedFile;

interface UtilisateurManagerInterface {
    public function processNewUser(Utilisateur $user, ?string $plainPassword, ?UploadedFile $photoFile): void;
    public function saveUser(Utilisateur $user): void;
}