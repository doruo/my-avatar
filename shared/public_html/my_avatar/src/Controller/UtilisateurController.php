<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\UtilisateurType;
use App\Form\UtilisateurUpdateType;
use App\Service\FlashMessageHelperInterface;
use App\Service\UtilisateurManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

final class UtilisateurController extends AbstractController
{
    public function __construct(
        private readonly FlashMessageHelperInterface $flashMessageHelper,
        private readonly UtilisateurManagerInterface $utilisateurManager,
    ){}

    #[Route('/', name: 'default', methods: ['GET'])]
    public function default(): Response
    {
        return $this->redirectToRoute('home');
    }

    #[Route('/accueil', name: 'home', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('accueil.html.twig');
    }

    #[Route('/inscription', name: 'user_inscription', methods: ['GET','POST'])]
    public function inscription(Request $request):Response
    {
        // Déjà connecté
        if($this->isGranted('ROLE_USER')) {
            return $this->redirectToRoute('home');
        }

        $utilisateur = new Utilisateur();
        $form = $this->createForm(UtilisateurType::class,$utilisateur,['method'=>'POST','action'=>$this->generateUrl('inscription')]);

        //Traitement du formulaire
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()) {
            $this->utilisateurManager->processNewUser($utilisateur,$form["plainPassword"]->getData(),$form["fichierPhotoProfil"]->getData());

            //On redirige vers la page suivante
            return $this->redirectToRoute('home');
        }
        $this->flashMessageHelper->addFormErrorsAsFlash($form);

        return $this->render('utilisateur/inscription.html.twig',["form"=>$form]);
    }

    #[Route('/connexion', name: 'user_connexion', methods: ['GET','POST'])]
    public function connexion(AuthenticationUtils $authenticationUtils): Response
    {
        if($this->getUser()!==null) return $this->redirectToRoute('accueil');
        // Déjà connecté
        if($this->isGranted('ROLE_USER')) {
            return $this->redirectToRoute('home');
        }
        return $this->render('utilisateur/connexion.html.twig', [
            'lastUsername' => $authenticationUtils->getLastUsername()
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/update', name: 'user_update',methods: ['GET','POST'])]
    public function update(Request $request):Response
    {
        /** @var Utilisateur $utilisateur */
        $utilisateur = $this->getUser();
        $form = $this->createForm(UtilisateurUpdateType::class,$utilisateur,['method'=>'POST','action'=>$this->generateUrl('update')]);

        //Traitement du formulaire
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()) {
            //$this->utilisateurManager->processNewUser($utilisateur,$form["plainPassword"]->getData(),$form["fichierPhotoProfil"]->getData());
            $this->flashMessageHelper->addFlash("success","Votre compte à bien été modif");

            $result = $this->utilisateurManager->processExistingUser($utilisateur,$form["currentPassword"]->getData(),$form["newPassword"]->getData());
            $nomRoute = $result?'accueil':'update';
            return $this->redirectToRoute($nomRoute);
        }
        $this->flashMessageHelper->addFormErrorsAsFlash($form);

        return $this->render('utilisateur/update.html.twig',["form"=>$form]);
    }

    #[Route('/{login}', name: 'user_page', methods: ['GET'])]
    public function pagePerso(string $login): Response
    {
        $utilisateur = $this->getUser();
        // Cas utilisateur inexistant
        if ($utilisateur === null) {
            $this->addFlash("error","Vous n'êtes pas connecté(e)");
            return $this->redirectToRoute("home");
        }
        return $this->render('utilisateur/page_perso.html.twig', ['login' => $login,]);
    }
}
