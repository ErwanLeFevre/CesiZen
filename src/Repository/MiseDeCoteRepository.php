<?php

namespace App\Repository;

use App\Entity\MiseDeCote;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class MiseDeCoteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MiseDeCote::class);
    }

    public function findArticlesMiseDeCoteForUser(User $user): array
    {
        return $this->createQueryBuilder('m')
            ->join('m.articlesMiseDeCote', 'am')
            ->join('am.article', 'a')
            ->addSelect('am', 'a')
            ->where('m.user = :user AND m.discriminant = :disc')
            ->setParameter('user', $user)
            ->setParameter('disc', 'article')
            ->orderBy('m.date', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findExercicesMiseDeCoteForUser(User $user): array
    {
        return $this->createQueryBuilder('m')
            ->join('m.exerciceMiseDeCote', 'em')
            ->join('em.exercice', 'e')
            ->addSelect('em', 'e')
            ->where('m.user = :user AND m.discriminant = :disc')
            ->setParameter('user', $user)
            ->setParameter('disc', 'exercice')
            ->orderBy('m.date', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
