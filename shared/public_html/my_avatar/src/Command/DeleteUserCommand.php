<?php

namespace App\Command;

use App\Repository\UtilisateurRepository;
use App\Service\UtilisateurManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'delete-user',
    description: 'Cette commande permet de supprimer un utilisateur, avec son login',
)]
class DeleteUserCommand extends Command
{
    public function __construct(private UtilisateurManagerInterface $utilisateurManager, private UtilisateurRepository $utilisateurRepository)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('login', InputArgument::REQUIRED, 'Login de l\'utilisateur');
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $login = $input->getArgument('login');

        $utilisateur = $this->utilisateurRepository->findOneBy(['login' => $login]);

        if ($utilisateur === null) {
            $io->error("Cet utilisateur n'existe pas.");
            return Command::FAILURE;
        }

        try{
            $this->utilisateurManager->delete($utilisateur);
            $io->success('L\'utilisateur a bien été supprimé. --help pour en savoir plus sur la commande.');

            return Command::SUCCESS;
        } catch (\Exception $e){
            $io->error($e->getMessage());
            return Command::FAILURE;
        }

    }
}
