<?php

namespace App\Repository;

use App\Entity\Evenement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Categorie;

/**
 * @extends ServiceEntityRepository<Evenement>
 */
class EvenementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Evenement::class);
    }

    public function findEvenementsAvenir(?Categorie $categorie = null): array
    {
        $query = $this->createQueryBuilder('e')
            ->andWhere('e.dateEvenement >= :date')
            ->setParameter('date', new \DateTimeImmutable())
            ->orderBy('e.dateEvenement', 'ASC');

        if ($categorie !== null) {
            $query->andWhere('e.categorie = :categorie')
                ->setParameter('categorie', $categorie);
            }

        return $query->getQuery()->getResult();
    }
    /**
     * Événements dont les réservations actives remplissent toutes les places.
     *
     * @return Evenement[]
     */
    public function findEvenementsComplets(): array
    {
        return $this->createQueryBuilder('e')
            // Seules les réservations non annulées occupent des places
            ->leftJoin('e.reservations', 'r', 'WITH', 'r.etat = true')
            ->groupBy('e.id')
            // Un événement sans réservation vaut zéro place prise, d'où le COALESCE
            ->having('e.nombrePlaces <= COALESCE(SUM(r.nombrePlaces), 0)')
            ->orderBy('e.dateEvenement', 'ASC')
            ->getQuery()
            ->getResult();
    }

//    /**
//     * @return Evenement[] Returns an array of Evenement objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('e.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Evenement
//    {
//        return $this->createQueryBuilder('e')
//            ->andWhere('e.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
