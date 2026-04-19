<?php

namespace App\Repository;

use App\Entity\Article;
use App\Entity\Category;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ArticleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Article::class);
    }

    public function findFeatured(int $limit = 4): array
    {
        return $this->createQueryBuilder('a')
            ->where('a.isFeatured = true AND a.isPublished = true')
            ->orderBy('a.datePublication', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()->getResult();
    }

    public function findLatestPublished(int $limit = 6): array
    {
        return $this->createQueryBuilder('a')
            ->where('a.isPublished = true')
            ->orderBy('a.datePublication', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()->getResult();
    }

    public function findAllPublished(): array
    {
        return $this->createQueryBuilder('a')
            ->where('a.isPublished = true')
            ->orderBy('a.datePublication', 'DESC')
            ->getQuery()->getResult();
    }

    public function findByCategory(Category $category): array
    {
        return $this->createQueryBuilder('a')
            ->where('a.category = :cat AND a.isPublished = true')
            ->setParameter('cat', $category)
            ->orderBy('a.datePublication', 'DESC')
            ->getQuery()->getResult();
    }

    public function findRelated(Article $article, int $limit = 3): array
    {
        $qb = $this->createQueryBuilder('a')
            ->where('a.isPublished = true AND a.id != :id')
            ->setParameter('id', $article->getId())
            ->setMaxResults($limit)
            ->orderBy('a.datePublication', 'DESC');

        if ($article->getCategory()) {
            $qb->andWhere('a.category = :cat')
               ->setParameter('cat', $article->getCategory());
        }

        return $qb->getQuery()->getResult();
    }
}