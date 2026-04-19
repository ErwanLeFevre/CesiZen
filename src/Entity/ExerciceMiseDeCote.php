<?php

namespace App\Entity;

use App\Repository\ExerciceMiseDeCoteRepository;
use Doctrine\ORM\Mapping as ORM;

// ============================================================
//  EXERCICE_MISE_DE_COTE – Héritage de MiseDeCote
// ============================================================
#[ORM\Entity(repositoryClass: ExerciceMiseDeCoteRepository::class)]
#[ORM\Table(name: 'exercice_misedecote')]
class ExerciceMiseDeCote
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(targetEntity: MiseDeCote::class, inversedBy: 'exerciceMiseDeCote')]
    #[ORM\JoinColumn(name: 'MiseDeCote_id', nullable: false, onDelete: 'CASCADE')]
    private ?MiseDeCote $miseDeCote = null;

    #[ORM\ManyToOne(targetEntity: Exercise::class, inversedBy: 'exerciceMiseDeCote')]
    #[ORM\JoinColumn(name: 'exercice_id', nullable: false, onDelete: 'CASCADE')]
    private ?Exercise $exercice = null;

    public function getId(): ?int { return $this->id; }
    public function getMiseDeCote(): ?MiseDeCote { return $this->miseDeCote; }
    public function setMiseDeCote(?MiseDeCote $m): static { $this->miseDeCote = $m; return $this; }
    public function getExercice(): ?Exercise { return $this->exercice; }
    public function setExercice(?Exercise $exercice): static { $this->exercice = $exercice; return $this; }
}
