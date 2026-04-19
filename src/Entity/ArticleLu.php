<?php

namespace App\Entity;

use App\Repository\ArticleLuRepository;
use Doctrine\ORM\Mapping as ORM;

// ============================================================
//  ARTICLE_LU – Réduit le score de stress
// ============================================================
#[ORM\Entity(repositoryClass: ArticleLuRepository::class)]
#[ORM\Table(name: 'article_lu')]
class ArticleLu
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Bilan::class, inversedBy: 'articlesLus')]
    #[ORM\JoinColumn(name: 'bilan_id', nullable: false, onDelete: 'CASCADE')]
    private ?Bilan $bilan = null;

    #[ORM\ManyToOne(targetEntity: Article::class, inversedBy: 'articlesLus')]
    #[ORM\JoinColumn(name: 'article_id', nullable: false, onDelete: 'CASCADE')]
    private ?Article $article = null;

    // Reprend la valeur de Article.pointReduction au moment du bilan
    #[ORM\Column(type: 'integer')]
    private int $pointReduction = 0;

    #[ORM\Column(type: 'datetime_immutable')]
    private ?\DateTimeImmutable $readAt = null;

    public function __construct()
    {
        $this->readAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getBilan(): ?Bilan { return $this->bilan; }
    public function setBilan(?Bilan $bilan): static { $this->bilan = $bilan; return $this; }
    public function getArticle(): ?Article { return $this->article; }
    public function setArticle(?Article $article): static
    {
        $this->article = $article;
        // Auto-copie du pointReduction depuis l'article
        if ($article) {
            $this->pointReduction = $article->getPointReduction();
        }
        return $this;
    }
    public function getPointReduction(): int { return $this->pointReduction; }
    public function setPointReduction(int $pointReduction): static { $this->pointReduction = $pointReduction; return $this; }
    public function getReadAt(): ?\DateTimeImmutable { return $this->readAt; }
}
