<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Anip;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AnipFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $records = [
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

        foreach ($records as [$npi, $nom, $prenom, $telephone]) {
            $manager->persist(new Anip($npi, $nom, $prenom, $telephone));
        }

        $manager->flush();
    }
}
