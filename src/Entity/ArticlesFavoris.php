<?php

namespace App\Entity;

use App\Repository\ArticlesFavorisRepository;
use Doctrine\ORM\Mapping as ORM;

// ============================================================
//  ARTICLES_FAVORIS – Héritage de Favoris (côté article)
// ============================================================
#[ORM\Entity(repositoryClass: ArticlesFavorisRepository::class)]
#[ORM\Table(name: 'articles_favoris')]
class ArticlesFavoris
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(targetEntity: Favoris::class, inversedBy: 'articlesFavoris')]
    #[ORM\JoinColumn(name: 'favori_id', nullable: false, onDelete: 'CASCADE')]
    private ?Favoris $favoris = null;

    #[ORM\ManyToOne(targetEntity: Article::class, inversedBy: 'articlesFavoris')]
    #[ORM\JoinColumn(name: 'article_id', nullable: false, onDelete: 'CASCADE')]
    private ?Article $article = null;

    public function getId(): ?int { return $this->id; }
    public function getFavoris(): ?Favoris { return $this->favoris; }
    public function setFavoris(?Favoris $favoris): static { $this->favoris = $favoris; return $this; }
    public function getArticle(): ?Article { return $this->article; }
    public function setArticle(?Article $article): static { $this->article = $article; return $this; }
}
