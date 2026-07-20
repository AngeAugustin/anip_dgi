<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\Anip;
use App\Entity\Dgi;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:seed-referentials',
    description: 'Charge les données de référence DGI et ANIP (utilisable en production)',
)]
final class SeedReferentialsCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('purge', null, InputOption::VALUE_NONE, 'Vide les tables avant d\'insérer');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        if ($input->getOption('purge')) {
            $this->entityManager->createQuery('DELETE FROM App\Entity\Anip')->execute();
            $this->entityManager->createQuery('DELETE FROM App\Entity\Dgi')->execute();
            $io->warning('Tables DGI et ANIP vidées.');
        }

        $dgiRecords = [
            ['1234567890123', 'SOCIETE ABC SARL'],
            ['9876543210987', 'ETS DUP'],
            ['1111222233334', 'GROUPE BENIN SERVICES SA'],
            ['5555666677778', 'ENTREPRISE KOFFI ET FILS'],
            ['4444333322221', 'TECHNOLOGIES NUMERIQUES SARL'],
            ['6666777788889', 'COMMERCE GENERAL ADEGBITE'],
            ['7777888899990', 'AGRO INDUSTRIE DU SUD'],
            ['8888999900001', 'BATIMENTS ET TRAVAUX PUBLICS SA'],
            ['1212121212121', 'PHARMACIE CENTRALE'],
            ['3434343434343', 'HOTEL PLAGE DOR'],
        ];

        $anipRecords = [
            ['1234567890123456', 'AHOUANVOEBLA', 'Jean', '0199999999'],
            ['9876543210987654', 'KOUASSI', 'Paul', '0155555555'],
            ['1122334455667788', 'DOSSOU', 'Marie', '0166666666'],
            ['2233445566778899', 'GBAGUIDI', 'Pierre', '0177777777'],
            ['3344556677889900', 'HOUNKPATIN', 'Amina', '0188888888'],
            ['4455667788990011', 'TOSSA', 'Eric', '0144444444'],
            ['5566778899001122', 'ZINSOU', 'Claire', '0133333333'],
            ['6677889900112233', 'AGBO', 'Serge', '0122222222'],
            ['7788990011223344', 'FADONOUGBO', 'Lucie', '0111111111'],
            ['8899001122334455', 'SOGLO', 'Martin', '0101010101'],
        ];

        foreach ($dgiRecords as [$ifu, $raisonSociale]) {
            if (null === $this->entityManager->getRepository(Dgi::class)->findOneBy(['ifu' => $ifu])) {
                $this->entityManager->persist(new Dgi($ifu, $raisonSociale));
            }
        }

        foreach ($anipRecords as [$npi, $nom, $prenom, $telephone]) {
            if (null === $this->entityManager->getRepository(Anip::class)->findOneBy(['npi' => $npi])) {
                $this->entityManager->persist(new Anip($npi, $nom, $prenom, $telephone));
            }
        }

        $this->entityManager->flush();
        $io->success('Référentiels DGI et ANIP initialisés.');

        return Command::SUCCESS;
    }
}
