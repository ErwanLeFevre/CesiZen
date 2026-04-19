<?php

namespace App\Entity;

use App\Repository\ExerciceFaitRepository;
use Doctrine\ORM\Mapping as ORM;

// ============================================================
//  EXERCICE_FAIT – Réduit le score de stress
// ============================================================
#[ORM\Entity(repositoryClass: ExerciceFaitRepository::class)]
#[ORM\Table(name: 'exercice_fait')]
class ExerciceFait
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Bilan::class, inversedBy: 'exercicesFaits')]
    #[ORM\JoinColumn(name: 'bilan_id', nullable: false, onDelete: 'CASCADE')]
    private ?Bilan $bilan = null;

    #[ORM\ManyToOne(targetEntity: Exercise::class, inversedBy: 'exercicesFaits')]
    #[ORM\JoinColumn(name: 'exercice_id', nullable: false, onDelete: 'CASCADE')]
    private ?Exercise $exercice = null;

    // Reprend la valeur de Exercise.pointReduction au moment du bilan
    #[ORM\Column(type: 'integer')]
    private int $pointReduction = 0;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $doneAt = null;

    public function __construct()
    {
        $this->doneAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getBilan(): ?Bilan { return $this->bilan; }
    public function setBilan(?Bilan $bilan): static { $this->bilan = $bilan; return $this; }
    public function getExercice(): ?Exercise { return $this->exercice; }
    public function setExercice(?Exercise $exercice): static
    {
        $this->exercice = $exercice;
        // Auto-copie du pointReduction depuis l'exercice
        if ($exercice) {
            $this->pointReduction = $exercice->getPointReduction();
        }
        return $this;
    }
    public function getPointReduction(): int { return $this->pointReduction; }
    public function setPointReduction(int $pointReduction): static { $this->pointReduction = $pointReduction; return $this; }
    public function getDoneAt(): ?\DateTimeImmutable { return $this->doneAt; }
}
