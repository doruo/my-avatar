<?php

namespace App\Service;

use App\Entity\Utilisateur;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\File\UploadedFile;

interface PictureServiceInterface
{
    function getPictureFile(string $hash): BinaryFileResponse;
    function setPictureFile(Utilisateur $user, ?UploadedFile $photoFile): void;
}