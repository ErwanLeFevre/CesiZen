<?php

namespace App\Entity;

use App\Repository\ExerciceFavorisRepository;
use Doctrine\ORM\Mapping as ORM;

// ============================================================
//  EXERCICE_FAVORIS – Héritage de Favoris (côté exercice)
// ============================================================
#[ORM\Entity(repositoryClass: ExerciceFavorisRepository::class)]
#[ORM\Table(name: 'exercice_favoris')]
class ExerciceFavoris
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(targetEntity: Favoris::class, inversedBy: 'exerciceFavoris')]
    #[ORM\JoinColumn(name: 'favori_id', nullable: false, onDelete: 'CASCADE')]
    private ?Favoris $favoris = null;

    #[ORM\ManyToOne(targetEntity: Exercise::class, inversedBy: 'exerciceFavoris')]
    #[ORM\JoinColumn(name: 'exercice_id', nullable: false, onDelete: 'CASCADE')]
    private ?Exercise $exercice = null;

    public function getId(): ?int { return $this->id; }
    public function getFavoris(): ?Favoris { return $this->favoris; }
    public function setFavoris(?Favoris $favoris): static { $this->favoris = $favoris; return $this; }
    public function getExercice(): ?Exercise { return $this->exercice; }
    public function setExercice(?Exercise $exercice): static { $this->exercice = $exercice; return $this; }
}
