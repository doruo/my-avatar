<?php

namespace App\Command;

use App\DTO\PlainPasswordDTO;
use App\Entity\Utilisateur;
use App\Service\UtilisateurManagerInterface;
use Symfony\Component\Config\Definition\Exception\Exception;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[AsCommand(
    name: 'create-user',
    description: 'Cette commande permet de créer un utilisateur depuis la console.',
)]
class CreateUserCommand extends Command
{
    public function __construct(private UtilisateurManagerInterface $utilisateurManager, private ValidatorInterface $validator)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('login', InputArgument::REQUIRED, 'Login de l\'utilisateur')
            ->addArgument('plainpassword', InputArgument::REQUIRED, 'Mot de passe de l\'utilisateur')
            ->addArgument('adresse_email', InputArgument::REQUIRED, 'Adresse mail de l\'utilisateur')
            ->addArgument('role', InputArgument::REQUIRED, 'rôle de l\'utilisateur')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $login = $input->getArgument('login');
        $dto = new PlainPasswordDTO();
        $dto->plainPassword = $input->getArgument('plainpassword');
        $mail = $input->getArgument('adresse_email');
        $role = $input->getArgument('role');

        $utilisateur = new Utilisateur();

        if ($role === 'admin') {
            // à mettre : l'ajouter en tant qu'admin
            $utilisateur->setRoles(['ROLE_ADMIN']); // à voir s'il faut ajouter ROLE_USER ou osef

        } else if ($role === 'user') {
            $utilisateur->setRoles([]); // à voir s'il faut ajouter ROLE_USER ou osef
        }

        $utilisateur->setLogin($login);
        $utilisateur->setAdresseEmail($mail);

        $errorsDTO = $this->validator->validate($dto);
        $errors = $this->validator->validate($utilisateur);

        // si une des règles n'est pas respecté (ex : login < 4)

        if ($errors->count() > 0 || $errorsDTO->count() > 0) {
            if ($errorsDTO->count() > 0) {
                foreach ($errorsDTO as $error) {
                    $io->error($error->getMessage());
                }
            }
            if ($errors->count() > 0) {
                foreach ($errors as $error) {
                    $io->error($error->getMessage());
                }
            }
            return self::FAILURE;
        }

        try {
            $this->utilisateurManager->processNewUser($utilisateur,$dto->plainPassword,null);
            $io->success('L\'utilisateur a bien été créé ! --help si tu veux en savoir plus');
            return Command::SUCCESS;
        } catch (Exception $e){
            $io->error($e->getMessage());
            return Command::FAILURE;
        }

    }
}
