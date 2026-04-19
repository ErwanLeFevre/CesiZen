<?php

namespace App\Repository;

use App\Entity\Role;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class RoleRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Role::class);
    }

    public function findByLibelle(string $libelle): ?Role
    {
        return $this->findOneBy(['libelle' => $libelle]);
    }

    public function findRoleUser(): ?Role
    {
        return $this->findByLibelle('ROLE_USER');
    }

    public function findRoleAdmin(): ?Role
    {
        return $this->findByLibelle('ROLE_ADMIN');
    }
}
