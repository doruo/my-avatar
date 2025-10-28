<?php

namespace App\Service;

use App\Entity\Utilisateur;
use Symfony\Component\HttpFoundation\File\UploadedFile;

interface UtilisateurManagerInterface {
    /**
     * Réalise toutes les opérations nécessaires avant l'enregistrement en base d'un nouvel utilisateur, après soumissions du formulaire (hachage du mot de passe, sauvegarde de la photo de profil...)
     * @param Utilisateur $user
     * @param ?string $plainPassword
     * @param ?UploadedFile $photoFile
     */
    function processNewUser(Utilisateur $user, ?string $plainPassword, ?UploadedFile $photoFile): void;
    public function processExistingUser(Utilisateur $user, ?string $previousPassword, ?string $newPassword): bool;
    /**
     * Save (or update if existing) user in database.
     * @param Utilisateur $user
     */
    public function save(Utilisateur $user): void;
    /**
     * Delete existing user in database.
     * @param Utilisateur $user
     */
    public function delete(Utilisateur $user): void;

    public function deleteProfilePicture(?Utilisateur $user): void;

    public function updateProfilePicture(?Utilisateur $user,?UploadedFile $photoFile): void;
}