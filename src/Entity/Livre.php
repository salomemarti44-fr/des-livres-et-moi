<?php

namespace App\Entity;

use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\MappedSuperclass]
abstract class Livre
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le titre est obligatoire.')]
    private ?string $titre = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le nom de l\'auteur ou de l\'autrice est obligatoire.')]
    private ?string $auteur = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'La maison d\'édition est obligatoire.')]
    private ?string $maisonEdition = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    #[Assert\NotNull(message: 'La date de parution est obligatoire.')]
    private ?DateTimeImmutable $dateParution = null;

    #[ORM\Column(length: 17)]
    #[Assert\NotBlank(message: 'L\'ISBN est obligatoire.')]
    #[Assert\Isbn]
    private ?string $isbn = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Le résumé est obligatoire.')]
    private ?string $resume = null;

    #[ORM\Column(length: 500, nullable: true)]
    #[Assert\Url]
    private ?string $couverture = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(?string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getAuteur(): ?string
    {
        return $this->auteur;
    }

    public function setAuteur(?string $auteur): static
    {
        $this->auteur = $auteur;

        return $this;
    }

    public function getMaisonEdition(): ?string
    {
        return $this->maisonEdition;
    }

    public function setMaisonEdition(?string $maisonEdition): static
    {
        $this->maisonEdition = $maisonEdition;

        return $this;
    }

    public function getDateParution(): ?DateTimeImmutable
    {
        return $this->dateParution;
    }

    public function setDateParution(DateTimeImmutable $dateParution): static
    {
        $this->dateParution = $dateParution;

        return $this;
    }

    public function getIsbn(): ?string
    {
        return $this->isbn;
    }

    public function setIsbn(?string $isbn): static
    {
        $this->isbn = $isbn;

        return $this;
    }

    public function getResume(): ?string
    {
        return $this->resume;
    }

    public function setResume(?string $resume): static
    {
        $this->resume = $resume;

        return $this;
    }

    public function getCouverture(): ?string
    {
        return $this->couverture;
    }

    public function setCouverture(?string $couverture): static
    {
        $this->couverture = $couverture;

        return $this;
    }
}
