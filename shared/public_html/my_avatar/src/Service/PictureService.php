<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class PictureService implements PictureServiceInterface
{
    public function getPictureFile(string $hash): BinaryFileResponse
    {
        // TODO: Verify if private/user is the current one -> fetch user -> verify hash integrity -> return picture
        $fileName = "";
        return new BinaryFileResponse($fileName);
    }
}