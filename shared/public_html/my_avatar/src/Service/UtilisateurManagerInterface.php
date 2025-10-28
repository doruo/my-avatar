<?php

namespace App\Service;

use App\Entity\Utilisateur;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * Service for handling user and CRUD operations.
 */
interface UtilisateurManagerInterface
{
    /**
     * Réalise toutes les opérations nécessaires avant l'enregistrement
     * en base d'un nouvel utilisateur,
     * après soumissions du formulaire (hachage du mot de passe, du mail, sauvegarde de la photo de profil...)
     * @param Utilisateur $user
     * @param ?string $plainPassword
     * @param ?UploadedFile $photoFile
     * @return void
     */
    public function processNewUser(Utilisateur $user, ?string $plainPassword, ?UploadedFile $photoFile): void;

    /**
     * Réalise toutes les opérations nécessaires avant la modification
     * en base d'un utilisateur existant,
     * après soumissions du formulaire (hachage du mot de passe, du mail, sauvegarde d'une nouvelle photo de profil)
     * @param Utilisateur $user
     * @param string|null $previousPassword
     * @param string|null $newPassword
     * @return bool si la modification a aboutit correctement
     */
    public function processExistingUser(Utilisateur $user, ?string $previousPassword, ?string $newPassword): bool;
    /**
     * Save (or update if existing) user in database.
     * @param Utilisateur $user
     */
    public function save(Utilisateur $user): void;
    /**
     * Delete existing user in database.
     * @param Utilisateur $user
     * @return void
     */
    public function delete(Utilisateur $user): void;
    public function deleteProfilePicture(?Utilisateur $user): void;

    public function updateProfilePicture(?Utilisateur $user,?UploadedFile $photoFile): void;
    
    /**
     * Returns if given login is available (free to create in database).
     */
    public function isLoginAvailable(string $login): bool;
    /**
     * Returns if given email is available (free to create in database).
     */
    public function isEmailAvailable(string $email): bool;

    public function setPictureMasked(Utilisateur $user, bool $isPictureMasked): void;

    public function getAllUsers() : array;
}
