<?php

namespace App\Repository;

use App\Entity\Favoris;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class FavorisRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Favoris::class);
    }

    public function findArticlesFavorisForUser(User $user): array
    {
        return $this->createQueryBuilder('f')
            ->join('f.articlesFavoris', 'af')
            ->join('af.article', 'a')
            ->addSelect('af', 'a')
            ->where('f.user = :user AND f.discriminant = :disc')
            ->setParameter('user', $user)
            ->setParameter('disc', 'article')
            ->orderBy('f.date', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findExercicesFavorisForUser(User $user): array
    {
        return $this->createQueryBuilder('f')
            ->join('f.exerciceFavoris', 'ef')
            ->join('ef.exercice', 'e')
            ->addSelect('ef', 'e')
            ->where('f.user = :user AND f.discriminant = :disc')
            ->setParameter('user', $user)
            ->setParameter('disc', 'exercice')
            ->orderBy('f.date', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
