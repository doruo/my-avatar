<?php

namespace App\Service;

use App\Entity\Utilisateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
final readonly class UtilisateurManager implements UtilisateurManagerInterface
{
    public function __construct(
        private UserPasswordHasherInterface                  $passwordHasher,
        private EntityManagerInterface                       $entityManager,
        private PictureServiceInterface                      $pictureService,
        private FlashMessageHelperInterface $flashMessageHelper,
    ) {}

    /**
     * Réalise toutes les opérations nécessaires avant l'enregistrement en base d'un nouvel utilisateur, après soumissions du formulaire (hachage du mot de passe, sauvegarde de la photo de profil...)
     * @param Utilisateur $user
     * @param ?string $plainPassword
     * @param ?UploadedFile $photoFile
    */
    public function processNewUser(Utilisateur $user, ?string $plainPassword, ?UploadedFile $photoFile): void
    {
        $user->setIsPictureMasked(false);
        //On chiffre le mot de passe
        $this->encodePassword($user, $plainPassword);
        //On sauvegarde (et on déplace) l'image de profil
        $this->pictureService->setPictureFile($user, $photoFile);
        $this->save($user);
        $this->flashMessageHelper->addFlash("success","Votre compte a bien été créé");
    }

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
     */
    public function save(Utilisateur $user): void
    {
        $user->setHashedEmail($user->getHashedEmail()); // get hashed return the hashed value of adresseEmail, not the property
        $this->entityManager->persist($user);
        $this->flush();
    }

    /**
     * Delete existing user in database.
     * @param Utilisateur $user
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
}
