<?php

namespace App\Service;

use App\Entity\Utilisateur;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * Service for handling user picturess.
 */
interface PictureServiceInterface
{
    public function getPictureFile(?Utilisateur $userConnected,string $hash): BinaryFileResponse;
    public function setPictureFile(Utilisateur $user, ?UploadedFile $photoFile): void;
}