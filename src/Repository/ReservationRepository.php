<?php

namespace App\Repository;

use App\Entity\Reservation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\Evenement;
use App\Entity\Utilisateur;

/**
 * @extends ServiceEntityRepository<Reservation>
 */
class ReservationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Reservation::class);
    }
    /**
     * Réservations d'un événement avec leur utilisateur, de la plus récente à la plus ancienne.
     *
     * @return Reservation[]
     */
    public function findByEvenement(Evenement $evenement): array
    {
        return $this->createQueryBuilder('r')
            // Charge l'utilisateur dans la même requête pour éviter une requête par ligne
            ->innerJoin('r.utilisateur', 'u')
            ->addSelect('u')
            ->andWhere('r.evenement = :evenement')
            ->setParameter('evenement', $evenement)
            ->orderBy('r.dateReservation', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function compterPlacesReservees(Evenement $evenement): int
    {
        return (int) $this->createQueryBuilder('r')
            ->select('SUM(r.nombrePlaces)')
            ->andWhere('r.evenement = :evenement')
            ->andWhere('r.etat = true')
            ->setParameter('evenement', $evenement)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findByUtilisateur(utilisateur $utilisateur): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.utilisateur = :utilisateur')
            ->setParameter('utilisateur', $utilisateur)
            ->orderBy('r.dateReservation', 'DESC')
            ->getQuery()
            ->getResult();
    }

//    /**
//     * @return Reservation[] Returns an array of Reservation objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('r.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Reservation
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
