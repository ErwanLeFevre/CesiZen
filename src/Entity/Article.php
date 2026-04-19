<?php

namespace App\Entity;

use App\Repository\ArticleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ArticleRepository::class)]
#[ORM\Table(name: 'article')]
class Article
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'articles')]
    #[ORM\JoinColumn(name: 'id_utilisateur_auteur', onDelete: 'SET NULL')]
    private ?User $auteur = null;

    #[ORM\ManyToOne(targetEntity: Category::class, inversedBy: 'articles')]
    #[ORM\JoinColumn(name: 'id_categorie', onDelete: 'SET NULL')]
    private ?Category $category = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $slug = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: 'text')]
    private ?string $contenu = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageUrl = null;

    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int $duree = null;              // temps de lecture en minutes

    #[ORM\Column(type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $datePublication = null;

    #[ORM\Column(type: 'integer')]
    private int $pointReduction = 0;        // points de réduction du stress

    #[ORM\Column(type: 'boolean')]
    private bool $isPublished = false;

    #[ORM\Column(type: 'boolean')]
    private bool $isFeatured = false;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\OneToMany(targetEntity: ArticlesFavoris::class, mappedBy: 'article', orphanRemoval: true)]
    private Collection $articlesFavoris;

    #[ORM\OneToMany(targetEntity: ArticlesMiseDeCote::class, mappedBy: 'article', orphanRemoval: true)]
    private Collection $articlesMiseDeCote;

    #[ORM\OneToMany(targetEntity: ArticleLu::class, mappedBy: 'article')]
    private Collection $articlesLus;

    public function __construct()
    {
        $this->createdAt         = new \DateTimeImmutable();
        $this->articlesFavoris   = new ArrayCollection();
        $this->articlesMiseDeCote = new ArrayCollection();
        $this->articlesLus       = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getAuteur(): ?User { return $this->auteur; }
    public function setAuteur(?User $auteur): static { $this->auteur = $auteur; return $this; }

    public function getCategory(): ?Category { return $this->category; }
    public function setCategory(?Category $category): static { $this->category = $category; return $this; }

    public function getTitre(): ?string { return $this->titre; }
    public function setTitre(string $titre): static { $this->titre = $titre; return $this; }

    // Alias pour compatibilité templates existants
    public function getTitle(): ?string { return $this->titre; }

    public function getSlug(): ?string { return $this->slug; }
    public function setSlug(string $slug): static { $this->slug = $slug; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }

    // Alias pour compatibilité templates existants
    public function getExcerpt(): ?string { return $this->description; }

    public function getContenu(): ?string { return $this->contenu; }
    public function setContenu(string $contenu): static { $this->contenu = $contenu; return $this; }

    // Alias pour compatibilité templates existants
    public function getContent(): ?string { return $this->contenu; }

    public function getImageUrl(): ?string { return $this->imageUrl; }
    public function setImageUrl(?string $imageUrl): static { $this->imageUrl = $imageUrl; return $this; }

    public function getDuree(): ?int { return $this->duree; }
    public function setDuree(?int $duree): static { $this->duree = $duree; return $this; }

    // Alias pour compatibilité templates existants
    public function getReadingTimeMinutes(): ?int { return $this->duree; }

    public function getDatePublication(): ?\DateTimeInterface { return $this->datePublication; }
    public function setDatePublication(?\DateTimeInterface $datePublication): static { $this->datePublication = $datePublication; return $this; }

    // Alias pour compatibilité templates existants
    public function getPublishedAt(): ?\DateTimeInterface { return $this->datePublication; }

    public function getPointReduction(): int { return $this->pointReduction; }
    public function setPointReduction(int $pointReduction): static { $this->pointReduction = $pointReduction; return $this; }

    public function isPublished(): bool { return $this->isPublished; }
    public function setIsPublished(bool $isPublished): static { $this->isPublished = $isPublished; return $this; }

    public function isFeatured(): bool { return $this->isFeatured; }
    public function setIsFeatured(bool $isFeatured): static { $this->isFeatured = $isFeatured; return $this; }

    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }

    public function getArticlesFavoris(): Collection { return $this->articlesFavoris; }
    public function getArticlesMiseDeCote(): Collection { return $this->articlesMiseDeCote; }
    public function getArticlesLus(): Collection { return $this->articlesLus; }
}
