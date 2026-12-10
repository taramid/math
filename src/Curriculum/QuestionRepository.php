<?php

namespace App\Curriculum;

use App\Curriculum\Entity\Question;
use App\Curriculum\Entity\Topic;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Random\Randomizer;
use Symfony\Bridge\Doctrine\Types\UuidType;
use Symfony\Component\Uid\Uuid;

/**
 * @extends ServiceEntityRepository<Question>
 */
class QuestionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Question::class);
    }

    /** @return list<Question> */
    public function findRandomByTopic(Topic $topic, int $limit = 10): array
    {
        return $this->findRandomByTopicId($topic->getId(), $limit);
    }

    /** @return list<Question> */
    public function findRandomByTopicId(Uuid $topicId, int $limit = 10): array
    {
        $ids = $this->createQueryBuilder('q')
            ->select('q.id')
            ->where('q.topic = :topicId')
            ->setParameter('topicId', $topicId, UuidType::NAME)
            ->getQuery()
            ->getSingleColumnResult();

        if ([] === $ids) {
            return [];
        }

        $randomizer = new Randomizer();

        $selectedIds = array_slice($randomizer->shuffleArray($ids), 0, $limit);

        return $randomizer->shuffleArray($this->findBy(['id' => $selectedIds]));
    }


//    /**
//     * @return Question[] Returns an array of Question objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('q')
//            ->andWhere('q.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('q.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Question
//    {
//        return $this->createQueryBuilder('q')
//            ->andWhere('q.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
