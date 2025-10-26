<?php

namespace App\Service;

use App\Entity\Utilisateur;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\JsonResponse;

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
    function processNewUser(Utilisateur $user, ?string $plainPassword, ?UploadedFile $photoFile): void;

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
    /**
     * Returns a formatted json response if given user is null (free to create in database).
     * @param Utilisateur|null $user
     * @return JsonResponse format: {"free": boolean}
     */
    public function isFree(?Utilisateur $user): JsonResponse;
}
