<?php

namespace App\Repository;

use App\Entity\Ecurie;
use App\Entity\Infraction;
use App\Entity\Pilote;
use Doctrine\DBAL\Types\Types;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Infraction>
 */
class InfractionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Infraction::class);
    }

    /**
     * @return Infraction[]
     */
    public function findByFiltres(?Ecurie $ecurie, ?Pilote $pilote, ?\DateTime $date): array
    {
        $qb = $this->createQueryBuilder('i')
            ->leftJoin('i.pilote', 'p')
            ->orderBy('i.date', 'DESC');

        if (null !== $ecurie) {
            $qb->andWhere('i.ecurie = :ecurie OR p.ecurie = :ecurie')->setParameter('ecurie', $ecurie);
        }

        if (null !== $pilote) {
            $qb->andWhere('i.pilote = :pilote')->setParameter('pilote', $pilote);
        }

        if (null !== $date) {
            $qb->andWhere('i.date = :date')->setParameter('date', $date, Types::DATE_MUTABLE);
        }

        return $qb->getQuery()->getResult();
    }

//    /**
//     * @return Infraction[] Returns an array of Infraction objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('i')
//            ->andWhere('i.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('i.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Infraction
//    {
//        return $this->createQueryBuilder('i')
//            ->andWhere('i.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
