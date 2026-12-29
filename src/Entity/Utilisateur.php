<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Deprecated;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_IDENTIFIANT', fields: ['identifiant'])]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
#[UniqueEntity(fields: ['identifiant'], message: 'Cet identifiant est déjà utilisé.')]
#[UniqueEntity(fields: ['email'], message: 'Un compte existe déjà avec cette adresse email.')]
class Utilisateur implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: 'L\'identifiant est obligatoire.')]
    #[Assert\Length(
        min: 3,
        max: 50,
        minMessage: 'L\'identifiant doit faire au moins {{ limit }} caractères.',
        maxMessage: 'L\'identifiant doit faire au maximum {{ limit }} caractères.'
    )]
    #[Assert\Regex(pattern: '/^[^@]+$/', message: 'L\'identifiant ne peut pas contenir de @')]
    private ?string $identifiant = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string|null The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Le nom est obligatoire.')]
    #[Assert\Length(
        min: 2,
        max: 180,
        minMessage: 'Le nom doit faire au moins {{ limit }} caractères.',
        maxMessage: 'Le nom doit faire au maximum {{ limit }} caractères.'
    )]
    private ?string $nom = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'Le prénom est obligatoire.')]
    #[Assert\Length(
        min: 2,
        max: 180,
        minMessage: 'Le prénom doit faire au moins {{ limit }} caractères.',
        maxMessage: 'Le prénom doit faire au maximum {{ limit }} caractères.'
    )]
    private ?string $prenom = null;

    #[ORM\Column(length: 180)]
    #[Assert\NotBlank(message: 'L\'email est obligatoire.')]
    #[Assert\Length(max: 180, maxMessage: 'L\'email doit faire au maximum {{ limit }} caractères.')]
    #[Assert\Email(message: 'L\'email n\'est pas valide.')]
    private ?string $email = null;

    /**
     * @var Collection<int, Exemplaire>
     */
    #[ORM\OneToMany(targetEntity: Exemplaire::class, mappedBy: 'proprietaire', orphanRemoval: true)]
    private Collection $exemplaires;

    /**
     * @var Collection<int, Pret>
     */
    #[ORM\OneToMany(targetEntity: Pret::class, mappedBy: 'emprunteur')]
    private Collection $emprunts;

    /**
     * @var Collection<int, Amitie>
     */
    #[ORM\OneToMany(targetEntity: Amitie::class, mappedBy: 'demandeur', orphanRemoval: true)]
    private Collection $demandesEnvoyees;

    /**
     * @var Collection<int, Amitie>
     */
    #[ORM\OneToMany(targetEntity: Amitie::class, mappedBy: 'destinataire', orphanRemoval: true)]
    private Collection $demandesRecues;

    public function __construct()
    {
        $this->exemplaires = new ArrayCollection();
        $this->emprunts = new ArrayCollection();
        $this->demandesEnvoyees = new ArrayCollection();
        $this->demandesRecues = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdentifiant(): ?string
    {
        return $this->identifiant;
    }

    public function setIdentifiant(string $identifiant): static
    {
        $this->identifiant = $identifiant;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->identifiant;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Ensure the session doesn't contain actual password hashes by CRC32C-hashing them, as supported since Symfony 7.3.
     */
    public function __serialize(): array
    {
        $data = (array) $this;
        $data["\0" . self::class . "\0password"] = hash('crc32c', $this->password);

        return $data;
    }

    #[Deprecated]
    public function eraseCredentials(): void
    {
        // @deprecated, to be removed when upgrading to Symfony 8
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * @return Collection<int, Exemplaire>
     */
    public function getExemplaires(): Collection
    {
        return $this->exemplaires;
    }

    public function addExemplaire(Exemplaire $exemplaire): static
    {
        if (!$this->exemplaires->contains($exemplaire)) {
            $this->exemplaires->add($exemplaire);
            $exemplaire->setProprietaire($this);
        }

        return $this;
    }

    public function removeExemplaire(Exemplaire $exemplaire): static
    {
        if ($this->exemplaires->removeElement($exemplaire)) {
            // set the owning side to null (unless already changed)
            if ($exemplaire->getProprietaire() === $this) {
                $exemplaire->setProprietaire(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Pret>
     */
    public function getEmprunts(): Collection
    {
        return $this->emprunts;
    }

    public function addEmprunt(Pret $emprunt): static
    {
        if (!$this->emprunts->contains($emprunt)) {
            $this->emprunts->add($emprunt);
            $emprunt->setEmprunteur($this);
        }

        return $this;
    }

    public function removeEmprunt(Pret $emprunt): static
    {
        if ($this->emprunts->removeElement($emprunt)) {
            // set the owning side to null (unless already changed)
            if ($emprunt->getEmprunteur() === $this) {
                $emprunt->setEmprunteur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Amitie>
     */
    public function getDemandesEnvoyees(): Collection
    {
        return $this->demandesEnvoyees;
    }

    public function addDemandeEnvoyee(Amitie $demandeEnvoyee): static
    {
        if (!$this->demandesEnvoyees->contains($demandeEnvoyee)) {
            $this->demandesEnvoyees->add($demandeEnvoyee);
            $demandeEnvoyee->setDemandeur($this);
        }

        return $this;
    }

    public function removeDemandeEnvoyee(Amitie $demandeEnvoyee): static
    {
        if ($this->demandesEnvoyees->removeElement($demandeEnvoyee)) {
            // set the owning side to null (unless already changed)
            if ($demandeEnvoyee->getDemandeur() === $this) {
                $demandeEnvoyee->setDemandeur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Amitie>
     */
    public function getDemandesRecues(): Collection
    {
        return $this->demandesRecues;
    }

    public function addDemandeRecue(Amitie $demandeRecue): static
    {
        if (!$this->demandesRecues->contains($demandeRecue)) {
            $this->demandesRecues->add($demandeRecue);
            $demandeRecue->setDestinataire($this);
        }

        return $this;
    }

    public function removeDemandeRecue(Amitie $demandeRecue): static
    {
        if ($this->demandesRecues->removeElement($demandeRecue)) {
            // set the owning side to null (unless already changed)
            if ($demandeRecue->getDestinataire() === $this) {
                $demandeRecue->setDestinataire(null);
            }
        }

        return $this;
    }
}
