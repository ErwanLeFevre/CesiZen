<?php

namespace App\Repository;

use App\Entity\ArticlesMiseDeCote;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ArticlesMiseDeCoteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ArticlesMiseDeCote::class);
    }
}
