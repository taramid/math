<?php

declare(strict_types=1);

namespace App\Activity;

use App\Activity\Entity\Run;
use App\Identity\Entity\Student;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Run>
 */
class RunRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Run::class);
    }

    /**
     * @return Run[] Returns an array of Run objects
     */
    public function findByStudent(Student $student, int $limit = 10): array
    {
        return $this->createQueryBuilder('r')
            ->andWhere('r.student = :student')
            ->setParameter('student', $student)
            ->orderBy('r.createdAt', \SortDirection::Descending)
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult()
        ;
    }

    public function findWithAllDetails(int $id): ?Run
    {
        return $this->createQueryBuilder('r')
            ->select('r', 't', 'c', 'q', 'o')
            ->leftJoin('r.topic', 't')
            ->leftJoin('r.challenges', 'c')
            ->leftJoin('c.question', 'q')
            ->leftJoin('q.options', 'o')
            ->where('r.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult()
        ;
    }

//    public function findOneBySomeField($value): ?Run
//    {
//        return $this->createQueryBuilder('r')
//            ->andWhere('r.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
