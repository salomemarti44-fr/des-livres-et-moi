<?php

namespace App\Entity;

use App\Enum\StatutAmitie;
use App\Repository\AmitieRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: AmitieRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_AMITIE_DEMANDEUR_DESTINATAIRE', fields: ['demandeur', 'destinataire'])]
#[UniqueEntity(fields: ['demandeur', 'destinataire'], message: 'Une demande d\'ami existe déjà pour cet utilisateur.')]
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

    #[ORM\ManyToOne(inversedBy: 'demandesEnvoyees')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Utilisateur $demandeur = null;

    #[ORM\ManyToOne(inversedBy: 'demandesRecues')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Utilisateur $destinataire = null;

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

    public function getDemandeur(): ?Utilisateur
    {
        return $this->demandeur;
    }

    public function setDemandeur(?Utilisateur $demandeur): static
    {
        $this->demandeur = $demandeur;

        return $this;
    }

    public function getDestinataire(): ?Utilisateur
    {
        return $this->destinataire;
    }

    public function setDestinataire(?Utilisateur $destinataire): static
    {
        $this->destinataire = $destinataire;

        return $this;
    }

    #[Assert\Callback()]
    public function validerDemandeurDifferentDuDestinataire(ExecutionContextInterface $context): void
    {
        if ($this->demandeur !== null && $this->demandeur === $this->destinataire) {
            $context->buildViolation('Vous ne pouvez pas vous envoyer une demande d\'ami.')
                ->atPath('destinataire')
                ->addViolation();
        }
    }
}
