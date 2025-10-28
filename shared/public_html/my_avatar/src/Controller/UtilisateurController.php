<?php

namespace App\Controller;

use App\Entity\Utilisateur;
use App\Form\UtilisateurPPUpdateType;
use App\Form\UtilisateurType;
use App\Form\UtilisateurUpdateType;
use App\Service\FlashMessageHelperInterface;
use App\Service\SessionServiceInterface;
use App\Service\UtilisateurManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\ExpressionLanguage\Expression;
use Symfony\Component\HttpFoundation\JsonResponse;

final class UtilisateurController extends AbstractController
{

    public function __construct(
        private readonly FlashMessageHelperInterface $flashMessageHelper,
        private readonly UtilisateurManagerInterface $utilisateurManager,
        private readonly SessionServiceInterface $sessionService,
    ){
    }

    #[Route('/', name: 'default', methods: ['GET'])]
    public function default(): Response
    {
        return $this->redirectToRoute('home');
    }

    #[Route('/accueil', name: 'home', options: ["expose" => true], methods: ['GET'])]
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
        $form = $this->createForm(UtilisateurType::class,$utilisateur,['method'=>'POST','action'=>$this->generateUrl('user_inscription')]);

        //Traitement du formulaire
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()) {
            $this->utilisateurManager->processNewUser($utilisateur,$form["plainPassword"]->getData(),$form["fichierPhotoProfil"]->getData());
            $this->addFlash("success","Votre compte a bien été créé");

            //On redirige vers la page suivante
            return $this->redirectToRoute('home');
        }
        $this->flashMessageHelper->addFormErrorsAsFlash($form);
        return $this->render('utilisateur/inscription.html.twig',["form"=>$form]);
    }
    
    #[Route('/connexion', name: 'user_connexion', methods: ['GET','POST'])]
    public function connexion(AuthenticationUtils $authenticationUtils): Response
    {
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

        // Doit etre connecté
        $this->denyAccessUnlessGranted('ROLE_USER');
        // Cas utilisateur inexistant
        if ($this->getUser() === null) {
            $this->addFlash("error","Vous n'êtes pas connecté(e)");
            return $this->redirectToRoute("home");
        }
        /** @var Utilisateur $utilisateur */
        $utilisateur = $this->getUser();
        $form = $this->createForm(UtilisateurUpdateType::class,$utilisateur,['method'=>'POST','action'=>$this->generateUrl('user_update')]);

        //Traitement du formulaire
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()) {
            $result = $this->utilisateurManager->processExistingUser($utilisateur,$form["currentPassword"]->getData(),$form["newPassword"]->getData());
            $nomRoute = $result?'home':'user_update';
            return $this->redirectToRoute($nomRoute);
        }
        $this->flashMessageHelper->addFormErrorsAsFlash($form);

        return $this->render('utilisateur/update.html.twig',["form"=>$form]);
    }

    #[Route('/profil', name: 'user_page',options: ["expose" => true], methods: ['GET'])]
    public function pagePerso(): Response
    {
        // Doit etre connecté
        $this->denyAccessUnlessGranted('ROLE_USER');
        // Cas utilisateur inexistant
        if ($this->getUser() === null) {
            $this->addFlash("error","Vous n'êtes pas connecté(e)");
            return $this->redirectToRoute("home");
        }

        $utilisateur = $this->getUser();
        $form = $this->createForm(UtilisateurPPUpdateType::class,$utilisateur,['method'=>'PATCH','action'=>$this->generateUrl('user_update_pp')]);

        return $this->render('utilisateur/page_perso.html.twig',["form"=>$form]);
    }

    #[Route('/profil/deleteProfilePicture', name: 'user_delete_pp',options: ["expose" => true], methods: ['DELETE'])]
    public function deleteProfilePicture(): Response
    {
        // Doit etre connecté
        $this->denyAccessUnlessGranted('ROLE_USER');
        // Cas utilisateur inexistant
        if ($this->getUser() === null) {
            $this->addFlash("error","Vous n'êtes pas connecté(e)");
            return $this->redirectToRoute("home");
        }

        $this->utilisateurManager->deleteProfilePicture($this->getUser());
        return new Response('User\'s PP deleted successfully.');
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/profile/updatePP', name: 'user_update_pp',methods: ['PATCH'])]
    public function updateProfilePicture(Request $request):Response
    {

        // Doit etre connecté
        $this->denyAccessUnlessGranted('ROLE_USER');
        // Cas utilisateur inexistant
        if ($this->getUser() === null) {
            $this->addFlash("error","Vous n'êtes pas connecté(e)");
            return $this->redirectToRoute("home");
        }
        /** @var Utilisateur $utilisateur */
        $utilisateur = $this->getUser();
        $form = $this->createForm(UtilisateurPPUpdateType::class,$utilisateur,['method'=>'PATCH','action'=>$this->generateUrl('user_update_pp')]);

        //Traitement du formulaire
        $form->handleRequest($request);
        if($form->isSubmitted() && $form->isValid()) {
            $this->utilisateurManager->updateProfilePicture($utilisateur,$form["fichierPhotoProfil"]->getData());

        }
        $this->flashMessageHelper->addFormErrorsAsFlash($form);

        return $this->redirectToRoute("user_page");
    }

    #[IsGranted(
        attribute: new Expression("
            is_granted('ROLE_USER')
            &&
            user.getUserIdentifier() === subject.getUserIdentifier()
            ||
            is_granted('ROLE_ADMIN')
            &&
            'ROLE_ADMIN' not in subject.getRoles()
        "),
        subject: "user",
    )]
    #[Route('/profil/delete/{login}', name: 'user_delete', options: ["expose" => true], methods: ['DELETE'])]
    public function delete(Request $request, ?Utilisateur $user) :  Response
    {
        $this->utilisateurManager->delete($user);

        if ($this->getUser()->getUserIdentifier() === $user->getUserIdentifier()) {
            $this->sessionService->end($request->getSession());
        }
        $this->addFlash("success","User deleted successfully.");

        return new Response('User deleted successfully.');
    }

    #[Route('/avatar/available/login/{login}', name: 'available_login', options: ["expose" => true], methods: ['GET'])]
    public function isLoginAvailable(string $login) :  JsonResponse {
        $isavailable = $this->utilisateurManager->isLoginAvailable($login);
        return new JsonResponse(['available' => $isavailable]);
    }

    #[Route('/avatar/available/email/{email}', name: 'available_email', options: ["expose" => true], methods: ['GET'])]
    public function isEmailAvailable(string $email) :  JsonResponse {
        $isavailable = $this->utilisateurManager->isEmailAvailable($email);
        return new JsonResponse(['available' => $isavailable]);
    }

    #[IsGranted('ROLE_USER')]
    #[IsGranted('ROLE_ADMIN')]
    #[Route('/gestionUtilisateurs', name: 'gestion_utilisateurs',methods: ['GET','POST'])]
    public function gestionUtilisateurs() : Response
    {
        /** @var Utilisateur[] */
        $utilisateurs = $this->utilisateurManager->getAllUsers();
        
        return $this->render('admin/gestion.html.twig',[
            "utilisateurs" => $utilisateurs,
        ]);
    }

    #[Route('/profilePicture/privacy/{ismasked}', name: 'post_self_picture_privacy',options: ["expose" => true],methods: ['POST'])]
    public function picture_privacy_post(string $ismasked):Response{
        // obligation d'être connecter pour cette route
        if(!$this->isGranted('ROLE_USER')) {
            return new Response(status: Response::HTTP_UNAUTHORIZED);
        }

        $this->utilisateurManager->setPictureMasked($this->getUser(), boolval($ismasked));
        $this->addFlash('success','Picture privacy changed with success');
        return new Response('Picture privacy changed with success');
    }
}

