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

    #[Route('/avatar/{hash}', name: 'get_picture_hashed',methods: ['GET'])]
    public function picture(string $hash):Response{
        return $this->pictureService->getPictureFileHashed($hash);
    }

    #[Route('/profilePicture/self', name: 'get_self_picture',methods: ['GET'])]
    public function picture_self():Response{
        // obligation d'être connecter pour cette route
        if(!$this->isGranted('ROLE_USER')) {
            return new Response(status: Response::HTTP_UNAUTHORIZED);
        }

        return $this->pictureService->getSelfPictureFile($this->getUser());
    }

    #[Route('/profilePicture/self/{isMasked}', name: 'post_self_picture',methods: ['POST'])]
    public function picture_privacy_change(bool $isMasked):Response{
        // obligation d'être connecter pour cette route
        if(!$this->isGranted('ROLE_USER')) {
            return new Response(status: Response::HTTP_UNAUTHORIZED);
        }

        $this->pictureService->setPictureMasked($this->getUser(), $isMasked);
        $this->addFlash('success','Picture privacy changed with success');
        return new Response('Picture privacy changed with success');
    }
}