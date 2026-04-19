<?php

namespace App\Entity;

use App\Repository\CategoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CategoryRepository::class)]
#[ORM\Table(name: 'categorie')]
class Category
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, unique: true)]
    private ?string $libelle = null;

    #[ORM\OneToMany(targetEntity: Article::class, mappedBy: 'category')]
    private Collection $articles;

    #[ORM\OneToMany(targetEntity: Exercise::class, mappedBy: 'category')]
    private Collection $exercices;

    public function __construct()
    {
        $this->articles  = new ArrayCollection();
        $this->exercices = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getLibelle(): ?string { return $this->libelle; }
    public function setLibelle(string $libelle): static { $this->libelle = $libelle; return $this; }

    // Alias pour compatibilité templates existants
    public function getName(): ?string { return $this->libelle; }

    public function getArticles(): Collection { return $this->articles; }
    public function getExercices(): Collection { return $this->exercices; }
}
