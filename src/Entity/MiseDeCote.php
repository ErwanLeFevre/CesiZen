<?php

namespace App\Entity;

use App\Repository\MiseDeCoteRepository;
use Doctrine\ORM\Mapping as ORM;

// ============================================================
//  MISE_DE_COTE – Classe mère
// ============================================================
#[ORM\Entity(repositoryClass: MiseDeCoteRepository::class)]
#[ORM\Table(name: 'misedecote')]
class MiseDeCote
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'misesDeCote')]
    #[ORM\JoinColumn(name: 'user_id', nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $date = null;

    // 'article' | 'exercice'
    #[ORM\Column(length: 20)]
    private string $discriminant;

    #[ORM\OneToOne(targetEntity: ArticlesMiseDeCote::class, mappedBy: 'miseDeCote', orphanRemoval: true)]
    private ?ArticlesMiseDeCote $articlesMiseDeCote = null;

    #[ORM\OneToOne(targetEntity: ExerciceMiseDeCote::class, mappedBy: 'miseDeCote', orphanRemoval: true)]
    private ?ExerciceMiseDeCote $exerciceMiseDeCote = null;

    public function __construct(string $discriminant)
    {
        $this->date         = new \DateTimeImmutable();
        $this->discriminant = $discriminant;
    }

    public function getId(): ?int { return $this->id; }
    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $user): static { $this->user = $user; return $this; }
    public function getDate(): ?\DateTimeImmutable { return $this->date; }
    public function getDiscriminant(): string { return $this->discriminant; }
    public function setDiscriminant(string $d): static { $this->discriminant = $d; return $this; }
    public function getArticlesMiseDeCote(): ?ArticlesMiseDeCote { return $this->articlesMiseDeCote; }
    public function getExerciceMiseDeCote(): ?ExerciceMiseDeCote { return $this->exerciceMiseDeCote; }
}
