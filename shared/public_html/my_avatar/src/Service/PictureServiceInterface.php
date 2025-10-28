<?php

namespace App\Service;

use App\Entity\Utilisateur;
use Symfony\Component\BrowserKit\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * Service for handling user picturess.
 */
interface PictureServiceInterface
{
    public function getSelfPictureFile(?Utilisateur $userConnected): BinaryFileResponse;

    public function getPictureFileHashed(string $hash): BinaryFileResponse;
    public function setPictureFile(Utilisateur $user, ?UploadedFile $photoFile): void;
    public function setPictureMasked(Utilisateur $user, bool $isPictureMasked): void;
}