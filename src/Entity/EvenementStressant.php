<?php

namespace App\Entity;

use App\Repository\EvenementStressantRepository;
use Doctrine\ORM\Mapping as ORM;

// ============================================================
//  EVENEMENT_STRESSANT – Augmente le score de stress
// ============================================================
#[ORM\Entity(repositoryClass: EvenementStressantRepository::class)]
#[ORM\Table(name: 'evenement_stressant')]
class EvenementStressant
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Bilan::class, inversedBy: 'evenementsStressants')]
    #[ORM\JoinColumn(name: 'bilan_id', nullable: false, onDelete: 'CASCADE')]
    private ?Bilan $bilan = null;

    #[ORM\Column(length: 255)]
    private ?string $libelle = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: 'integer')]
    private int $pointStresse = 0;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $date = null;

    public function __construct()
    {
        $this->date = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getBilan(): ?Bilan { return $this->bilan; }
    public function setBilan(?Bilan $bilan): static { $this->bilan = $bilan; return $this; }
    public function getLibelle(): ?string { return $this->libelle; }
    public function setLibelle(string $libelle): static { $this->libelle = $libelle; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }
    public function getPointStresse(): int { return $this->pointStresse; }
    public function setPointStresse(int $pointStresse): static { $this->pointStresse = $pointStresse; return $this; }
    public function getDate(): ?\DateTimeImmutable { return $this->date; }
    public function setDate(\DateTimeImmutable $date): static { $this->date = $date; return $this; }
}
