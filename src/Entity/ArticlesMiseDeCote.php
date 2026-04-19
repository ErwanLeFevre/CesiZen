<?php

namespace App\Entity;

use App\Repository\ArticlesMiseDeCoteRepository;
use Doctrine\ORM\Mapping as ORM;

// ============================================================
//  ARTICLES_MISE_DE_COTE – Héritage de MiseDeCote
// ============================================================
#[ORM\Entity(repositoryClass: ArticlesMiseDeCoteRepository::class)]
#[ORM\Table(name: 'articles_misedecote')]
class ArticlesMiseDeCote
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(targetEntity: MiseDeCote::class, inversedBy: 'articlesMiseDeCote')]
    #[ORM\JoinColumn(name: 'MiseDeCote_id', nullable: false, onDelete: 'CASCADE')]
    private ?MiseDeCote $miseDeCote = null;

    #[ORM\ManyToOne(targetEntity: Article::class, inversedBy: 'articlesMiseDeCote')]
    #[ORM\JoinColumn(name: 'article_id', nullable: false, onDelete: 'CASCADE')]
    private ?Article $article = null;

    public function getId(): ?int { return $this->id; }
    public function getMiseDeCote(): ?MiseDeCote { return $this->miseDeCote; }
    public function setMiseDeCote(?MiseDeCote $m): static { $this->miseDeCote = $m; return $this; }
    public function getArticle(): ?Article { return $this->article; }
    public function setArticle(?Article $article): static { $this->article = $article; return $this; }
}
