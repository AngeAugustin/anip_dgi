<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Anip;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Anip>
 */
class AnipRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Anip::class);
    }

    public function findOneByNpi(string $npi): ?Anip
    {
        return $this->findOneBy(['npi' => $npi]);
    }
}
