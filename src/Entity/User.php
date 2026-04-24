<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: 'utilisateur')]
#[UniqueEntity(fields: ['email'], message: 'Un compte existe déjà avec cet email.')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Relation vers la table Role (un seul rôle par utilisateur)
    #[ORM\ManyToOne(targetEntity: Role::class, inversedBy: 'users')]
    #[ORM\JoinColumn(name: 'id_role', nullable: false)]
    private ?Role $role = null;

    #[ORM\Column(length: 180, unique: true)]
    #[Assert\NotBlank(message: "L'email est obligatoire.")]
    #[Assert\Email(message: "L'email {{ value }} n'est pas valide.")]
    private ?string $email = null;

    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le prénom est obligatoire.')]
    private ?string $prenom = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: 'Le nom est obligatoire.')]
    private ?string $nom = null;

    #[ORM\Column(type: 'boolean')]
    private bool $estActif = true;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\OneToMany(targetEntity: Bilan::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $bilans;

    #[ORM\OneToMany(targetEntity: Favoris::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $favoris;

    #[ORM\OneToMany(targetEntity: MiseDeCote::class, mappedBy: 'user', orphanRemoval: true)]
    private Collection $misesDeCote;

    #[ORM\OneToMany(targetEntity: Article::class, mappedBy: 'auteur')]
    private Collection $articles;

    public function __construct()
    {
        $this->createdAt   = new \DateTimeImmutable();
        $this->bilans      = new ArrayCollection();
        $this->favoris     = new ArrayCollection();
        $this->misesDeCote = new ArrayCollection();
        $this->articles    = new ArrayCollection();
    }

    // ── UserInterface ────────────────────────────────────────

    public function getUserIdentifier(): string { return (string) $this->email; }

    public function getRoles(): array
    {
        $roles = ['ROLE_USER'];
        if ($this->role?->getLibelle()) {
            $roles[] = $this->role->getLibelle();
        }
        return array_unique($roles);
    }

    public function eraseCredentials(): void {}

    // ── Getters / Setters ────────────────────────────────────

    public function getId(): ?int { return $this->id; }

    public function getRole(): ?Role { return $this->role; }
    public function setRole(?Role $role): static { $this->role = $role; return $this; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $email): static { $this->email = $email; return $this; }

    public function getPassword(): string { return $this->password; }
    public function setPassword(string $password): static { $this->password = $password; return $this; }

    public function getPrenom(): ?string { return $this->prenom; }
    public function setPrenom(string $prenom): static { $this->prenom = $prenom; return $this; }

    public function getNom(): ?string { return $this->nom; }
    public function setNom(string $nom): static { $this->nom = $nom; return $this; }

    public function getFullName(): string { return $this->prenom . ' ' . $this->nom; }

    public function isEstActif(): bool { return $this->estActif; }
    public function setEstActif(bool $estActif): static { $this->estActif = $estActif; return $this; }

    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }

    public function isAdmin(): bool
    {
        return $this->role?->getLibelle() === 'ROLE_ADMIN';
    }

    public function getBilans(): Collection { return $this->bilans; }
    public function getFavoris(): Collection { return $this->favoris; }
    public function getMisesDeCote(): Collection { return $this->misesDeCote; }
    public function getArticles(): Collection { return $this->articles; }
}
