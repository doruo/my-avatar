<?php

namespace App\Service;

use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Service for handling user and CRUD operations.
 */
final readonly class UtilisateurManager implements UtilisateurManagerInterface
{
    public function __construct(
        private UserPasswordHasherInterface                  $passwordHasher,
        private UtilisateurRepository                        $repository,
        private EntityManagerInterface                       $entityManager,
        private PictureServiceInterface                      $pictureService,
        private FlashMessageHelperInterface                  $flashMessageHelper,
    ) {}

    /**
     * Réalise toutes les opérations nécessaires avant l'enregistrement
     * en base d'un nouvel utilisateur,
     * après soumissions du formulaire (hachage du mot de passe, du mail, sauvegarde de la photo de profil...)
     * @param Utilisateur $user
     * @param ?string $plainPassword
     * @param ?UploadedFile $photoFile
     * @return void
     */
    public function processNewUser(Utilisateur $user, ?string $plainPassword, ?UploadedFile $photoFile): void
    {
        $user->setIsPictureMasked(false);
        //On chiffre le mot de passe
        $this->encodePassword($user, $plainPassword);
        //On sauvegarde (et on déplace) l'image de profil
        $this->pictureService->setPictureFile($user, $photoFile);
        $this->save($user);
    }

    /**
     * Réalise toutes les opérations nécessaires avant la modification
     * en base d'un utilisateur existant,
     * après soumissions du formulaire (hachage du mot de passe, du mail, sauvegarde d'une nouvelle photo de profil)
     * @param Utilisateur $user
     * @param string|null $previousPassword
     * @param string|null $newPassword
     * @return bool si la modification a aboutit correctement
     */
    public function processExistingUser(Utilisateur $user, ?string $previousPassword, ?string $newPassword): bool
    {
        if(!$this->passwordHasher->isPasswordValid($user, $previousPassword)) {
            $this->flashMessageHelper->addFlash("error","Précedent mot de passe incorrect");
            return false;
        }
        $this->encodePassword($user, $newPassword);
        $this->save($user);
        $this->flashMessageHelper->addFlash("success","Votre compte a bien été modifié !");
        return true;
    }

    /**
     * Save (or update if existing) user in database.
     * @param Utilisateur $user
     * @return void
     */
    public function save(Utilisateur $user): void
    {
        $user->setHashedEmail($user->getHashedEmail()); // get hashed return the hashed value of adresseEmail, not the property
        $this->entityManager->persist(object: $user);
        $this->flush();
    }

    /**
     * Delete existing user in database.
     * @param Utilisateur $user
     * @return void
     */
    public function delete(Utilisateur $user): void
    {
        $this->entityManager->remove($user);
        $this->flush();
    }

    public function deleteProfilePicture(?Utilisateur $user): void{
        $deletedSomething = $this->pictureService->deletePictureFile($user);
        if($deletedSomething) {
            $this->save($user);
            $this->flashMessageHelper->addFlash("success","Votre image de profil a bien été supprimé !");
        }else{
            $this->flashMessageHelper->addFlash("error","Vous n'avez pas d'image définit !");

        }
    }

    public function updateProfilePicture(?Utilisateur $user,?UploadedFile $photoFile): void{
        $this->pictureService->deletePictureFile($user);
        $this->pictureService->setPictureFile($user, $photoFile);
        $this->save($user);
        $this->flashMessageHelper->addFlash("success","Votre image de profil a bien été mise à jour !");
    }


    /**
     * Chiffre le mot de passe puis l'affecte au champ correspondant dans la classe de l'utilisateur
     * @param Utilisateur $user
     * @param ?string $plainPassword
     */
    private function encodePassword(Utilisateur $user, ?string $plainPassword): void
    {
        //On chiffre le mot de passe en clair
        $hashed = $this->passwordHasher->hashPassword($user, $plainPassword);
        //On met à jour l'attribut "password" de l'utilisateur
        $user->setPassword($hashed);
    }

    /**
     * Flushes all changes to objects that have been queued up to now to the database.
     * This effectively synchronizes the in-memory state of managed objects with the database.
     */
    private function flush():void {
        $this->entityManager->flush();
    }

    /**
     * Returns if given login is available (free to create in database).
     */
    public function isLoginAvailable(string $login): bool{
        $user = $this->repository->findOneBy(criteria: ['login' => $login]);
        return $user === null;
    }
    
    /**
     * Returns if given email is available (free to create in database).
     */
    public function isEmailAvailable(string $email): bool{
        $user = $this->repository->findOneBy(criteria: ['adresseEmail' => $email]);
        return $user === null;
    }

    public function setPictureMasked(Utilisateur $user, bool $isPictureMasked): void
    {
        $user->setIsPictureMasked($isPictureMasked);
        $this->save($user);
    }

    public function getAllUsers() : array {
        /** @var Utilisateur[] */
        return $this->repository->getAllUsers();
    }
}
