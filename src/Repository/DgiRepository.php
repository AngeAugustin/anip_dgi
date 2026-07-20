<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Dgi;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Dgi>
 */
class DgiRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Dgi::class);
    }

    public function findOneByIfu(string $ifu): ?Dgi
    {
        return $this->findOneBy(['ifu' => $ifu]);
    }
}
