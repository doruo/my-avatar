<?php

namespace App\Service;

use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\User\UserInterface;
final readonly class UtilisateurManager implements UtilisateurManagerInterface
{
    public function __construct(
        //Injection du service UserPasswordHasherInterface
        private UserPasswordHasherInterface                  $passwordHasher,
        private EntityManagerInterface                       $entityManager,
        private UtilisateurRepository                        $utilisateurRepository,
        private PictureServiceInterface                      $pictureService,
        private FlashMessageHelperInterface $flashMessageHelper,
    ) {}

    /**
     * Réalise toutes les opérations nécessaires avant l'enregistrement en base d'un nouvel utilisateur, après soumissions du formulaire (hachage du mot de passe, sauvegarde de la photo de profil...)
     */
    public function processNewUser(Utilisateur $user, ?string $plainPassword, ?UploadedFile $photoFile): void
    {
        //On chiffre le mot de passe
        $this->encodePassword($user, $plainPassword);
        //On sauvegarde (et on déplace) l'image de profil
        $this->pictureService->setPictureFile($user, $photoFile);
        $this->saveUser($user);
        $this->flashMessageHelper->addFlash("success","Votre compte a bien été créé");
    }


    public function processExistingUser(Utilisateur $user, ?string $previousPassword, ?string $newPassword): bool
    {
        if(!$this->passwordHasher->isPasswordValid($user, $previousPassword)) {
            $this->flashMessageHelper->addFlash("error","Précedent mot de passe incorrect");
            return false;
        }
        $this->encodePassword($user, $newPassword);
        $this->saveUser($user);
        $this->flashMessageHelper->addFlash("success","Votre compte à bien été modifier");
        return true;
    }

    /**
     * Sauvegarde (ou maj si existant) un utilisateur en base de donnée.
     * @param $user
     * @return void
     */
    private function saveUser($user): void
    {
        $this->entityManager->persist($user);
        $this->entityManager->flush();
    }

    /**
     * Chiffre le mot de passe puis l'affecte au champ correspondant dans la classe de l'utilisateur
     */
    private function encodePassword(Utilisateur $user, ?string $plainPassword): void
    {
        //On chiffre le mot de passe en clair
        $hashed = $this->passwordHasher->hashPassword($user, $plainPassword);
        //On met à jour l'attribut "password" de l'utilisateur
        $user->setPassword($hashed);
    }

    /**
    * @return Utilisateur[] Returns an array of all Utilisateur objects
    */
    public function findAll(): array {
        return $this->utilisateurRepository->findAll();
    }
}
