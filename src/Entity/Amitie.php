<?php

namespace App\Entity;

use App\Enum\StatutAmitie;
use App\Repository\AmitieRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AmitieRepository::class)]
class Amitie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(enumType: StatutAmitie::class)]
    private StatutAmitie $statut = StatutAmitie::EN_ATTENTE;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $dateDemande;

    public function __construct()
    {
        $this->dateDemande = new \DateTimeImmutable('now');
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStatut(): StatutAmitie
    {
        return $this->statut;
    }

    public function setStatut(StatutAmitie $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getDateDemande(): \DateTimeImmutable
    {
        return $this->dateDemande;
    }

    public function setDateDemande(\DateTimeImmutable $dateDemande): static
    {
        $this->dateDemande = $dateDemande;

        return $this;
    }
}
