<?php

namespace App\Repository;

use App\Entity\Materiel;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class MaterielRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Materiel::class);
    }

    public function findAvecCategorie(?string $recherche = null, ?int $categorieId = null): array
    {
        $qb = $this->createQueryBuilder('m')
            ->leftJoin('m.categorie', 'c')
            ->addSelect('c')
            ->orderBy('m.reference', 'ASC');

        if ($recherche !== null && trim($recherche) !== '') {
            $qb->andWhere('(m.nom LIKE :recherche OR m.reference LIKE :recherche OR m.description LIKE :recherche OR c.nom LIKE :recherche)')
                ->setParameter('recherche', '%' . trim($recherche) . '%');
        }

        if ($categorieId !== null && $categorieId > 0) {
            $qb->andWhere('c.id = :categorieId')
                ->setParameter('categorieId', $categorieId);
        }

        return $qb->getQuery()->getResult();
    }
}