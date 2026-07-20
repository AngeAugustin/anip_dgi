<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Dgi;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class DgiFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $records = [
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

        foreach ($records as [$ifu, $raisonSociale]) {
            $manager->persist(new Dgi($ifu, $raisonSociale));
        }

        $manager->flush();
    }
}
