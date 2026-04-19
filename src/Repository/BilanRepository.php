<?php

namespace App\Repository;

use App\Entity\Bilan;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class BilanRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Bilan::class);
    }

    /**
     * Dernier bilan d'un utilisateur (avec son score chargé en eager)
     */
    public function findLatestForUser(User $user): ?Bilan
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.scoreBilan', 's')
            ->leftJoin('s.resultat', 'r')
            ->addSelect('s', 'r')
            ->where('b.user = :user')
            ->setParameter('user', $user)
            ->orderBy('b.date', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    /**
     * Historique des bilans d'un utilisateur avec scores
     */
    public function findHistoryForUser(User $user, int $limit = 10): array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.scoreBilan', 's')
            ->leftJoin('s.resultat', 'r')
            ->addSelect('s', 'r')
            ->where('b.user = :user')
            ->setParameter('user', $user)
            ->orderBy('b.date', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    /**
     * Bilans avec tous les contributeurs chargés (pour la page détail)
     */
    public function findFullBilan(int $id): ?Bilan
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.scoreBilan', 's')->addSelect('s')
            ->leftJoin('s.resultat', 'r')->addSelect('r')
            ->leftJoin('b.evenementsStressants', 'e')->addSelect('e')
            ->leftJoin('b.exercicesFaits', 'ef')->addSelect('ef')
            ->leftJoin('ef.exercice', 'ex')->addSelect('ex')
            ->leftJoin('b.articlesLus', 'al')->addSelect('al')
            ->leftJoin('al.article', 'a')->addSelect('a')
            ->where('b.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
