<?php

namespace App\Repository;

use App\Entity\Pret;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Pret>
 */
class PretRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Pret::class);
    }

    /**
     * @return Pret[]
     */
    public function findByEmprunteur(User $user): array
    {
        return $this->createQueryBuilder('p')
            ->addSelect('m')
            ->join('p.materiel', 'm')
            ->andWhere('p.emprunteur = :user')
            ->setParameter('user', $user)
            ->orderBy('p.dateDebut', 'DESC')
            ->addOrderBy('p.id', 'DESC')
            ->getQuery()
            ->getResult();
    }
}