<?php

namespace App\Entity;

use App\Repository\FavorisRepository;
use Doctrine\ORM\Mapping as ORM;

// ============================================================
//  FAVORIS – Classe mère (héritage par table concrète)
// ============================================================
#[ORM\Entity(repositoryClass: FavorisRepository::class)]
#[ORM\Table(name: 'favoris')]
class Favoris
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'favoris')]
    #[ORM\JoinColumn(name: 'user_id', nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $date = null;

    // 'article' | 'exercice'
    #[ORM\Column(length: 20)]
    private string $discriminant;

    #[ORM\OneToOne(targetEntity: ArticlesFavoris::class, mappedBy: 'favoris', orphanRemoval: true)]
    private ?ArticlesFavoris $articlesFavoris = null;

    #[ORM\OneToOne(targetEntity: ExerciceFavoris::class, mappedBy: 'favoris', orphanRemoval: true)]
    private ?ExerciceFavoris $exerciceFavoris = null;

    public function __construct(string $discriminant)
    {
        $this->date          = new \DateTimeImmutable();
        $this->discriminant  = $discriminant;
    }

    public function getId(): ?int { return $this->id; }
    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $user): static { $this->user = $user; return $this; }
    public function getDate(): ?\DateTimeImmutable { return $this->date; }
    public function getDiscriminant(): string { return $this->discriminant; }
    public function setDiscriminant(string $discriminant): static { $this->discriminant = $discriminant; return $this; }
    public function getArticlesFavoris(): ?ArticlesFavoris { return $this->articlesFavoris; }
    public function getExerciceFavoris(): ?ExerciceFavoris { return $this->exerciceFavoris; }
}
