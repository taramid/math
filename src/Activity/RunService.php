<?php

declare(strict_types=1);

namespace App\Activity;

use App\Activity\Dto\ChallengeReview;
use App\Activity\Dto\RunReview;
use App\Activity\Entity\Challenge;
use App\Activity\Entity\Run;
use App\Curriculum\Dto\Answer;
use App\Curriculum\Entity\Topic;
use App\Curriculum\Topic\TopicEngineResolver;
use App\Identity\Entity\Student;
use Doctrine\ORM\EntityManagerInterface;

final readonly class RunService
{
    public function __construct(
        private EntityManagerInterface $em,
        private RunRepository $runRepository,
        private ChallengeRepository $challengeRepository,
        private TopicEngineResolver $engineResolver,
    ) {}

    /**
     * @return Run[] most recent runs first
     */
    public function getHistory(Student $student, int $limit = 50): array
    {
        return $this->runRepository->findByStudent($student, $limit);
    }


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


    public function getChallenge(Run $run): ?Challenge
    {
        $revealed = $this->challengeRepository->findRevealed($run);

        if (null !== $revealed) {
            return $revealed;
        }

        $pending = $this->challengeRepository->findNextPending($run);

        if (null !== $pending) {

            $pending->reveal();
            $this->em->flush();

            return $pending;
        }

        return null;
    }


    public function submitAnswer(Challenge $challenge, Answer $answer): void
    {
        $topic = $challenge->getRun()->getTopic();
        $topicEngine = $this->engineResolver->resolve($topic);

        $checkResult = $topicEngine->checkAnswer($challenge->getQuestion(), $answer);

        if (true === $checkResult->isCorrect) {
            $challenge->markCorrect();
        } else {
            $challenge->markWrong($checkResult->wrongAnswer);
        }

        $this->em->flush();
    }


    public function giveUp(Challenge $challenge): void
    {
        $challenge->markGivenUp();

        $this->em->flush();
    }


    public function getChallengeReview(Challenge $challenge): ChallengeReview
    {
        $question = $challenge->getQuestion();
        $solution = $this->engineResolver
            ->resolve($question->getTopic())
            ->getSolution($question);

        return new ChallengeReview($challenge, $solution);
    }


    public function getRunReview(Run $run): RunReview
    {
        $topicEngine = $this->engineResolver->resolve($run->getTopic());
        $reviews = [];

        foreach ($run->getChallenges() as $challenge) {
            $solution = $topicEngine->getSolution($challenge->getQuestion());
            $reviews[] = new ChallengeReview($challenge, $solution);
        }

        return new RunReview($run, $reviews);
    }
}
