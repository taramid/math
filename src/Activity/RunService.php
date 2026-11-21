<?php

declare(strict_types=1);

namespace App\Activity;

use App\Activity\Entity\Challenge;
use App\Activity\Entity\Run;
use App\Curriculum\Entity\Topic;
use App\Curriculum\Topic\TopicEngineResolver;
use App\Identity\Entity\Student;
use Doctrine\ORM\EntityManagerInterface;

final readonly class RunService
{
    public function __construct(
        private EntityManagerInterface $em,
        private ChallengeRepository $challengeRepository,
        private TopicEngineResolver $engineResolver,
    ) {}

    public function create(Student $student, Topic $topic): Run
    {
        $run = new Run($student, $topic);
        $this->em->persist($run);

        $questions = $this->engineResolver->resolve($topic)->prepareQuestions();

        foreach ($questions as $question) {
            $challenge = new Challenge($run, $question);
            $this->em->persist($challenge);
        }

        $this->em->flush();

        return $run;
    }


    public function getNextChallenge(Run $run): ?Challenge
    {
        $challenge = $this->challengeRepository->findNextPending($run);

        if (null === $challenge) {
            return null;
        }

        $challenge->reveal();
        $this->em->flush();

        return $challenge;
    }
}
