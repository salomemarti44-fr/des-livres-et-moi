<?php

namespace App\Entity;

use App\Enum\StatutExemplaire;
use App\Repository\ExemplaireRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ExemplaireRepository::class)]
class Exemplaire extends Livre
{
    #[ORM\Column(enumType: StatutExemplaire::class)]
    private StatutExemplaire $statut = StatutExemplaire::DISPONIBLE;

    public function getStatut(): StatutExemplaire
    {
        return $this->statut;
    }

    public function setStatut(StatutExemplaire $statut): static
    {
        $this->statut = $statut;

        return $this;
    }
}
