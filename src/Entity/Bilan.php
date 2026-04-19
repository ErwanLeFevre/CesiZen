<?php

namespace App\Entity;

use App\Repository\BilanRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

// ============================================================
//  BILAN – Le bilan A UN score (FK score_id dans Bilan)
// ============================================================
#[ORM\Entity(repositoryClass: BilanRepository::class)]
#[ORM\Table(name: 'bilan')]
class Bilan
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'bilans')]
    #[ORM\JoinColumn(name: 'user_id', nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;

    // FK : le bilan possède le score (et non l'inverse)
    #[ORM\OneToOne(targetEntity: ScoreBilan::class, inversedBy: 'bilan')]
    #[ORM\JoinColumn(name: 'score_id', onDelete: 'SET NULL')]
    private ?ScoreBilan $scoreBilan = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $date = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $notes = null;

    // Les trois contributeurs au calcul du score
    #[ORM\OneToMany(targetEntity: EvenementStressant::class, mappedBy: 'bilan', orphanRemoval: true, cascade: ['persist'])]
    private Collection $evenementsStressants;

    #[ORM\OneToMany(targetEntity: ExerciceFait::class, mappedBy: 'bilan', orphanRemoval: true, cascade: ['persist'])]
    private Collection $exercicesFaits;

    #[ORM\OneToMany(targetEntity: ArticleLu::class, mappedBy: 'bilan', orphanRemoval: true, cascade: ['persist'])]
    private Collection $articlesLus;

    public function __construct()
    {
        $this->date                 = new \DateTimeImmutable();
        $this->evenementsStressants = new ArrayCollection();
        $this->exercicesFaits       = new ArrayCollection();
        $this->articlesLus          = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $user): static { $this->user = $user; return $this; }

    public function getScoreBilan(): ?ScoreBilan { return $this->scoreBilan; }
    public function setScoreBilan(?ScoreBilan $scoreBilan): static { $this->scoreBilan = $scoreBilan; return $this; }

    public function getDate(): ?\DateTimeImmutable { return $this->date; }
    public function setDate(\DateTimeImmutable $date): static { $this->date = $date; return $this; }

    public function getNotes(): ?string { return $this->notes; }
    public function setNotes(?string $notes): static { $this->notes = $notes; return $this; }

    public function getEvenementsStressants(): Collection { return $this->evenementsStressants; }
    public function addEvenementStressant(EvenementStressant $e): static
    {
        if (!$this->evenementsStressants->contains($e)) {
            $this->evenementsStressants->add($e);
            $e->setBilan($this);
        }
        return $this;
    }

    public function getExercicesFaits(): Collection { return $this->exercicesFaits; }
    public function addExerciceFait(ExerciceFait $e): static
    {
        if (!$this->exercicesFaits->contains($e)) {
            $this->exercicesFaits->add($e);
            $e->setBilan($this);
        }
        return $this;
    }

    public function getArticlesLus(): Collection { return $this->articlesLus; }
    public function addArticleLu(ArticleLu $a): static
    {
        if (!$this->articlesLus->contains($a)) {
            $this->articlesLus->add($a);
            $a->setBilan($this);
        }
        return $this;
    }

    // ── Calcul du score brut ──────────────────────────────────
    // Score = somme des points stressants - somme des réductions
    public function calculerScore(): int
    {
        $points = 0;

        foreach ($this->evenementsStressants as $e) {
            $points += $e->getPointStresse();
        }
        foreach ($this->exercicesFaits as $e) {
            $points -= $e->getPointReduction();
        }
        foreach ($this->articlesLus as $a) {
            $points -= $a->getPointReduction();
        }

        return max(0, min(100, $points));
    }
}
