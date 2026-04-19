<?php

namespace App\Repository;

use App\Entity\Resultat;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ResultatRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Resultat::class);
    }

    /**
     * Trouve le résultat pré-enregistré correspondant à un score donné.
     * Ex: score=45 → retourne le Resultat dont score_min=30, score_max=59
     */
    public function findByScore(int $score): ?Resultat
    {
        return $this->createQueryBuilder('r')
            ->where('r.scoreMin <= :score AND r.scoreMax >= :score')
            ->setParameter('score', $score)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
