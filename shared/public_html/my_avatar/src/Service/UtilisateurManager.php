<?php

namespace App\Service;

use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
class UtilisateurManager implements UtilisateurManagerInterface
{
    public function __construct(
        //Injection du paramètre dossier_photo_profil
        #[Autowire('%dossier_photo_profil%')] private readonly string $photo_path,
        //Injection du service UserPasswordHasherInterface
        private readonly UserPasswordHasherInterface                  $passwordHasher,
        private readonly EntityManagerInterface                       $entityManager,
        private readonly UtilisateurRepository                        $utilisateurRepository,
    ) {}

    /**
     * Réalise toutes les opérations nécessaires avant l'enregistrement en base d'un nouvel utilisateur, après soumissions du formulaire (hachage du mot de passe, sauvegarde de la photo de profil...)
     */
    public function processNewUser(Utilisateur $user, ?string $plainPassword, ?UploadedFile $photoFile): void
    {
        //On chiffre le mot de passe
        $this->encodePassword($user, $plainPassword);
        //On sauvegarde (et on déplace) l'image de profil
        $this->savePhotoProfil($user, $photoFile);
        // Ajoute publication à la base de donnée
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
     * Sauvegarde l'image de profil dans le dossier de destination puis affecte son nom au champ correspondant dans la classe de l'utilisateur
     */
    private function savePhotoProfil(Utilisateur $user, ?UploadedFile $photoFile): void
    {
        if ($photoFile != null) {
            //On configure le nom de l'image à sauvegarder
            $fileName = uniqid($user->getLogin()) . '.' . $photoFile->guessExtension();
            //On la déplace vers son dossier de destination
            $photoFile->move($this->photo_path, $fileName);
            //On met à jour l'attribut "nomPhotoProfil" de l'utilisateur
            $user->setProfilePictureName($fileName);
        }
    }

    /**
    * @return Utilisateur[] Returns an array of all Utilisateur objects
    */
    public function findAll(): array {
        return $this->utilisateurRepository->findAll();
    }
}
