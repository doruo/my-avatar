<?php

namespace App\Service;

use App\Entity\Utilisateur;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final readonly class PictureService implements PictureServiceInterface
{
    public function __construct(
        //Injection du paramètre dossier_photo_profil
        #[Autowire('%dossier_photo_profil%')] private string $photo_path,
    )
    {
    }
    public function getPictureFile(string $hash): BinaryFileResponse
    {
        // TODO: Verify if private/user is the current one -> fetch user -> verify hash integrity -> return picture
        $fileName = "";
        return new BinaryFileResponse($fileName);
    }

    /**
     * Sauvegarde l'image de profil dans le dossier de destination puis affecte son nom au champ correspondant dans la classe de l'utilisateur
     */
    public function setPictureFile(Utilisateur $user, ?UploadedFile $photoFile): void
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
}