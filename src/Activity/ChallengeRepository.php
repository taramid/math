<?php

namespace App\Activity;

use App\Activity\Entity\Challenge;
use App\Activity\Entity\Run;
use App\Activity\Enum\ChallengeStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Challenge>
 */
class ChallengeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Challenge::class);
    }

    public function findRevealed(Run $run): ?Challenge
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.run = :run')
            ->andWhere('c.status = :status')
            ->setParameter('run', $run)
            ->setParameter('status', ChallengeStatus::Revealed)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findNextPending(Run $run): ?Challenge
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.run = :run')
            ->andWhere('c.status = :status')
            ->setParameter('run', $run)
            ->setParameter('status', ChallengeStatus::Pending)
            ->orderBy('c.id', 'ASC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }

//    /**
//     * @return Challenge[] Returns an array of Challenge objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('c.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Challenge
//    {
//        return $this->createQueryBuilder('c')
//            ->andWhere('c.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
