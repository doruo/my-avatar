<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

interface PictureServiceInterface
{
    function getPictureFile(string $hash): BinaryFileResponse;
}