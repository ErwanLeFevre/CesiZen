<?php

namespace App\Entity;

use App\Repository\ExerciseRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ExerciseRepository::class)]
#[ORM\Table(name: 'exercice')]
class Exercise
{
    const TYPE_BREATHING  = 'breathing';
    const TYPE_MEDITATION = 'meditation';
    const TYPE_RELAXATION = 'relaxation';
    const TYPE_YOGA       = 'yoga';
    const TYPE_COGNITIVE  = 'cognitive';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Category::class, inversedBy: 'exercices')]
    #[ORM\JoinColumn(name: 'id_categorie', onDelete: 'SET NULL')]
    private ?Category $category = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $slug = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: 'text')]
    private ?string $instruction = null;

    #[ORM\Column(length: 50)]
    private string $type = self::TYPE_BREATHING;

    #[ORM\Column(length: 50)]
    private string $difficulte = 'débutant';

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageUrl = null;

    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int $duree = null;             // durée en minutes

    #[ORM\Column(type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $datePublication = null;

    #[ORM\Column(type: 'integer')]
    private int $pointReduction = 0;        // points de réduction du stress

    #[ORM\Column(type: 'boolean')]
    private bool $isPublished = true;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\OneToMany(targetEntity: ExerciceFavoris::class, mappedBy: 'exercice', orphanRemoval: true)]
    private Collection $exerciceFavoris;

    #[ORM\OneToMany(targetEntity: ExerciceMiseDeCote::class, mappedBy: 'exercice', orphanRemoval: true)]
    private Collection $exerciceMiseDeCote;

    #[ORM\OneToMany(targetEntity: ExerciceFait::class, mappedBy: 'exercice')]
    private Collection $exercicesFaits;

    public function __construct()
    {
        $this->createdAt          = new \DateTimeImmutable();
        $this->exerciceFavoris    = new ArrayCollection();
        $this->exerciceMiseDeCote = new ArrayCollection();
        $this->exercicesFaits     = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getCategory(): ?Category { return $this->category; }
    public function setCategory(?Category $category): static { $this->category = $category; return $this; }

    public function getTitre(): ?string { return $this->titre; }
    public function setTitre(string $titre): static { $this->titre = $titre; return $this; }

    // Alias compatibilité templates
    public function getTitle(): ?string { return $this->titre; }

    public function getSlug(): ?string { return $this->slug; }
    public function setSlug(string $slug): static { $this->slug = $slug; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }

    public function getInstruction(): ?string { return $this->instruction; }
    public function setInstruction(string $instruction): static { $this->instruction = $instruction; return $this; }

    // Alias compatibilité templates
    public function getInstructions(): ?string { return $this->instruction; }

    public function getType(): string { return $this->type; }
    public function setType(string $type): static { $this->type = $type; return $this; }

    public function getDifficulte(): string { return $this->difficulte; }
    public function setDifficulte(string $difficulte): static { $this->difficulte = $difficulte; return $this; }

    // Alias compatibilité templates
    public function getDifficulty(): string { return $this->difficulte; }

    public function getImageUrl(): ?string { return $this->imageUrl; }
    public function setImageUrl(?string $imageUrl): static { $this->imageUrl = $imageUrl; return $this; }

    public function getDuree(): ?int { return $this->duree; }
    public function setDuree(?int $duree): static { $this->duree = $duree; return $this; }

    // Alias compatibilité templates
    public function getDurationMinutes(): ?int { return $this->duree; }

    public function getDatePublication(): ?\DateTimeInterface { return $this->datePublication; }
    public function setDatePublication(?\DateTimeInterface $d): static { $this->datePublication = $d; return $this; }

    public function getPointReduction(): int { return $this->pointReduction; }
    public function setPointReduction(int $pointReduction): static { $this->pointReduction = $pointReduction; return $this; }

    public function isPublished(): bool { return $this->isPublished; }
    public function setIsPublished(bool $isPublished): static { $this->isPublished = $isPublished; return $this; }

    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }

    public function getExerciceFavoris(): Collection { return $this->exerciceFavoris; }
    public function getExerciceMiseDeCote(): Collection { return $this->exerciceMiseDeCote; }
    public function getExercicesFaits(): Collection { return $this->exercicesFaits; }

    public function getTypeLabel(): string
    {
        return match($this->type) {
            self::TYPE_BREATHING  => 'Respiration',
            self::TYPE_MEDITATION => 'Méditation',
            self::TYPE_RELAXATION => 'Relaxation',
            self::TYPE_YOGA       => 'Yoga',
            self::TYPE_COGNITIVE  => 'Cognitif',
            default               => ucfirst($this->type),
        };
    }

    public static function getTypes(): array
    {
        return [
            self::TYPE_BREATHING  => 'Respiration',
            self::TYPE_MEDITATION => 'Méditation',
            self::TYPE_RELAXATION => 'Relaxation',
            self::TYPE_YOGA       => 'Yoga',
            self::TYPE_COGNITIVE  => 'Cognitif',
        ];
    }
}
