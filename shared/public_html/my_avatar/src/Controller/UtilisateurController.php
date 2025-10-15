<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\UtilisateurType;
use App\Repository\UtilisateurRepository;
use App\Service\FlashMessageHelperInterface;
use App\Service\UtilisateurManagerInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

final class UtilisateurController extends AbstractController
{
    public function __construct(
        private readonly FlashMessageHelperInterface $flashMessageHelper,
    ){}
    #[Route('/accueil', name: 'accueil')]
    public function index(): Response
    {
        return $this->render('accueil.html.twig', [
            'controller_name' => 'UtilisateurController',
        ]);
    }

    #[Route('/', name: 'default')]
    public function default(): Response
    {
        return $this->index();
    }

    #[Route('/inscription', name: 'inscription',methods: ['GET','POST'])]
    public function inscription(
        Request $request,
        EntityManagerInterface $entityManager,
        UtilisateurManagerInterface $utilisateurManager
    ):Response
    {
        $utilisateur = new Utilisateur();
        $form = $this->createForm(UtilisateurType::class,$utilisateur,['method'=>'POST','action'=>$this->generateUrl('inscription')]);

        //Traitement du formulaire
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()) {

            $utilisateurManager->processNewUser($utilisateur,$form["plainPassword"]->getData(),$form["fichierPhotoProfil"]->getData());
            $this->flashMessageHelper->addFlash("success","Votre compte à bien été crée");

            //On redirige vers la page suivante
            return $this->redirectToRoute('accueil');
        }
        $this->flashMessageHelper->addFormErrorsAsFlash($form);

        return $this->render('utilisateur/inscription.html.twig',["form"=>$form]);
    }

    #[Route('/connexion', name: 'connexion', methods: ['GET','POST'])]
    public function connexion(AuthenticationUtils $authenticationUtils): Response
    {
        $lastUsername = $authenticationUtils->getLastUsername();
        return $this->render('utilisateur/connexion.html.twig', [
            'lastUsername' => $lastUsername
        ]);
    }

    #[Route('/avatar/{hash}', name: 'photoHash',methods: ['GET'])]
    public function photoHash(string $hash, UtilisateurRepository $utilisateurRepository):Response{
        $user = $utilisateurRepository->findOneBy(['profilePictureName'=> $hash]);
        if ($user !== null) $fileName = $user->getProfilePictureName();
        else {
            $this->flashMessageHelper->addFlash('error','Failed to find user');
            $fileName = "DEFAULT"; 
        }
        return new BinaryFileResponse($fileName);
    }

}
