<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\DgiRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DgiRepository::class)]
#[ORM\Table(name: 'dgi')]
#[ORM\UniqueConstraint(name: 'uniq_dgi_ifu', columns: ['ifu'])]
class Dgi
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 13)]
    private string $ifu;

    #[ORM\Column(length: 255)]
    private string $raisonSociale;

    public function __construct(string $ifu, string $raisonSociale)
    {
        $this->ifu = $ifu;
        $this->raisonSociale = $raisonSociale;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIfu(): string
    {
        return $this->ifu;
    }

    public function setIfu(string $ifu): self
    {
        $this->ifu = $ifu;

        return $this;
    }

    public function getRaisonSociale(): string
    {
        return $this->raisonSociale;
    }

    public function setRaisonSociale(string $raisonSociale): self
    {
        $this->raisonSociale = $raisonSociale;

        return $this;
    }
}
