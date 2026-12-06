<?php

namespace App\Repository;

use App\Entity\Auteur;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Auteur>
 */
class AuteurRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Auteur::class);
    }

    // requête 2 en DQL : les auteurs qui ont écrit plus de $nbMin livres
    public function findAvecPlusDeLivres(int $nbMin): array
    {
        $query = $this->getEntityManager()->createQuery(
            'SELECT a FROM App\Entity\Auteur a
            JOIN a.livres l
            GROUP BY a.id
            HAVING COUNT(l.id) > :nbMin
            ORDER BY a.nom ASC'
        );
        $query->setParameter('nbMin', $nbMin);

        return $query->getResult();
    }
}
