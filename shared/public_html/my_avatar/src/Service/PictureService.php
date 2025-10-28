<?php

namespace App\Service;

use App\Entity\Utilisateur;
use App\Repository\UtilisateurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Filesystem\Filesystem;
use function Symfony\Component\Translation\t;

final readonly class PictureService implements PictureServiceInterface
{
    public function __construct(
        //Injection du paramètre dossier_photo_profil
        #[Autowire('%dossier_photo_profil%')] private string $photo_path,
        private UtilisateurRepository $utilisateurRepository
    )
    {
    }
    private function getPictureFile(?Utilisateur $user, bool $chekingMasked): BinaryFileResponse
    {
        if($user !== null && $user->getProfilePictureName() !== null && (!$user->getIsPictureMasked() || !$chekingMasked)){
            $fileName = $this->photo_path ."/".$user->getProfilePictureName();
        }else{
            $fileName = $this->photo_path . "/default/anonyme.png";
        }

        return new BinaryFileResponse($fileName);
    }

    public function getSelfPictureFile(?Utilisateur $userConnected): BinaryFileResponse{
        return $this->getPictureFile($userConnected, false);
    }

    public function getPictureFileHashed(string $hash): BinaryFileResponse{
        $userPictured = $this->utilisateurRepository->findByHashedEmail($hash);
        return $this->getPictureFile($userPictured, true);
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

    public function deletePictureFile(?Utilisateur $user): bool{
        $fs = new Filesystem();

        $fileName = $user->getProfilePictureName();

        if ($fileName!==null) {
            $filePath = $this->photo_path . DIRECTORY_SEPARATOR . $fileName;

            if ($fs->exists($filePath)) {
                $fs->remove($filePath);
            }

            $user->setProfilePictureName(null);
            return true;
        }
        return false;

    }
}