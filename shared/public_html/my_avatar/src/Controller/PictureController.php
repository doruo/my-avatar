<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\PictureServiceInterface;

final class PictureController extends AbstractController
{
    public function __construct(
        private readonly PictureServiceInterface $pictureService,
    ){}
    #[Route('/avatar/{hash}', name: 'get_picture',methods: ['GET'])]
    public function picture(string $hash):Response{
        return $this->pictureService->getPictureFile($this->getUser(),$hash);
    }

}