<?php

namespace App\Repository;

use App\Entity\Livre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Livre>
 */
class LivreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Livre::class);
    }

    // requête 1 avec le query builder : les livres dont le titre commence par $lettre
    public function findByPremiereLettre(string $lettre): array
    {
        return $this->createQueryBuilder('l')
            ->andWhere('l.titre LIKE :lettre')
            ->setParameter('lettre', $lettre.'%')
            ->orderBy('l.titre', 'ASC')
            ->getQuery()
            ->getResult();
    }

    // requête 3 : le nombre de livres
    public function compterLivres(): int
    {
        return $this->createQueryBuilder('l')
            ->select('COUNT(l.id)')
            ->getQuery()
            ->getSingleScalarResult();
    }
}
