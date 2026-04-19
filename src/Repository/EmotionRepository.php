<?php

namespace App\Repository;

use App\Entity\Emotion;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class EmotionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Emotion::class);
    }

    public function findActive(): array
    {
        return $this->createQueryBuilder('e')
            ->where('e.isActive = true')
            ->orderBy('e.libelle', 'ASC')
            ->getQuery()->getResult();
    }
}
