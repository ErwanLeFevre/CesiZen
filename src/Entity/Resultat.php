<?php

namespace App\Entity;

use App\Repository\ResultatRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

// ============================================================
//  RESULTAT – Résultats pré-enregistrés selon plage de score
// ============================================================
#[ORM\Entity(repositoryClass: ResultatRepository::class)]
#[ORM\Table(name: 'resultat')]
class Resultat
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: 'integer')]
    #[Assert\Range(min: 0, max: 100)]
    private int $scoreMin = 0;

    #[ORM\Column(type: 'integer')]
    #[Assert\Range(min: 0, max: 100)]
    #[Assert\GreaterThanOrEqual(propertyPath: 'scoreMin', message: 'Le score maximum doit être supérieur ou égal au score minimum.')]
    private int $scoreMax = 100;

    #[ORM\Column(length: 50)]
    private ?string $stresseLevel = null;   // 'faible' | 'modéré' | 'élevé' | 'critique'

    #[ORM\Column(length: 100)]
    private ?string $stresseLibelle = null; // 'Pas stressé', 'Modérément stressé'…

    #[ORM\Column(type: 'text')]
    private ?string $commentaire = null;

    #[ORM\Column(length: 7)]
    private ?string $couleur = null;        // ex: '#4a9b52'

    #[ORM\OneToMany(targetEntity: ScoreBilan::class, mappedBy: 'resultat')]
    private Collection $scoresBilan;

    public function __construct()
    {
        $this->scoresBilan = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getScoreMin(): int { return $this->scoreMin; }
    public function setScoreMin(int $scoreMin): static { $this->scoreMin = $scoreMin; return $this; }
    public function getScoreMax(): int { return $this->scoreMax; }
    public function setScoreMax(int $scoreMax): static { $this->scoreMax = $scoreMax; return $this; }
    public function getStresseLevel(): ?string { return $this->stresseLevel; }
    public function setStresseLevel(string $stresseLevel): static { $this->stresseLevel = $stresseLevel; return $this; }
    public function getStresseLibelle(): ?string { return $this->stresseLibelle; }
    public function setStresseLibelle(string $stresseLibelle): static { $this->stresseLibelle = $stresseLibelle; return $this; }
    public function getCommentaire(): ?string { return $this->commentaire; }
    public function setCommentaire(string $commentaire): static { $this->commentaire = $commentaire; return $this; }
    public function getCouleur(): ?string { return $this->couleur; }
    public function setCouleur(string $couleur): static { $this->couleur = $couleur; return $this; }
    public function getScoresBilan(): Collection { return $this->scoresBilan; }
}
