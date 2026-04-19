<?php

namespace App\Entity;

use App\Repository\ScoreBilanRepository;
use Doctrine\ORM\Mapping as ORM;

// ============================================================
//  SCORE_BILAN – Score calculé, lié au Résultat pré-enregistré
// ============================================================
#[ORM\Entity(repositoryClass: ScoreBilanRepository::class)]
#[ORM\Table(name: 'score_bilan')]
class ScoreBilan
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Le résultat pré-enregistré correspondant à ce score
    #[ORM\ManyToOne(targetEntity: Resultat::class, inversedBy: 'scoresBilan')]
    #[ORM\JoinColumn(name: 'resultat_id', nullable: false)]
    private ?Resultat $resultat = null;

    #[ORM\Column(type: 'integer')]
    private int $scoreCalcule = 0;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $date = null;

    // Relation inverse vers Bilan (un score appartient à un bilan)
    #[ORM\OneToOne(targetEntity: Bilan::class, mappedBy: 'scoreBilan')]
    private ?Bilan $bilan = null;

    public function __construct()
    {
        $this->date = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }

    public function getResultat(): ?Resultat { return $this->resultat; }
    public function setResultat(?Resultat $resultat): static { $this->resultat = $resultat; return $this; }

    public function getScoreCalcule(): int { return $this->scoreCalcule; }
    public function setScoreCalcule(int $scoreCalcule): static { $this->scoreCalcule = $scoreCalcule; return $this; }

    public function getDate(): ?\DateTimeImmutable { return $this->date; }

    public function getBilan(): ?Bilan { return $this->bilan; }

    // ── Méthodes utilitaires ─────────────────────────────────

    public function getStresseLevel(): ?string
    {
        return $this->resultat?->getStresseLevel();
    }

    public function getStresseLibelle(): ?string
    {
        return $this->resultat?->getStresseLibelle();
    }

    public function getCouleur(): ?string
    {
        return $this->resultat?->getCouleur();
    }

    public function getCommentaire(): ?string
    {
        return $this->resultat?->getCommentaire();
    }
}
