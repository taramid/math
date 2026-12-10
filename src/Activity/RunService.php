<?php

declare(strict_types=1);

namespace App\Activity;

use App\Activity\Dto\ChallengeReview;
use App\Activity\Dto\RunReview;
use App\Activity\Entity\Challenge;
use App\Activity\Entity\Run;
use App\Activity\Event\RunCompletedEvent;
use App\Curriculum\Dto\Answer;
use App\Curriculum\Entity\Topic;
use App\Curriculum\Topic\TopicEngineResolver;
use App\Identity\Entity\Student;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

final readonly class RunService
{
    public function __construct(
        private EntityManagerInterface $em,
        private RunRepository $runRepository,
        private ChallengeRepository $challengeRepository,
        private TopicEngineResolver $engineResolver,
        private EventDispatcherInterface $dispatcher,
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

        $questions = $this->engineResolver->resolve($topic)->prepareQuestions($topic);

        foreach ($questions as $question) {
            $challenge = new Challenge($run, $question);
            $this->em->persist($challenge);
        }

        $this->em->flush();

        return $run;
    }


    public function getChallenge(Run $run): ?Challenge
    {
        if ($run->isCompleted()) {
            return null;
        }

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

        $this->tryCompleteRun($challenge->getRun());
    }


    public function giveUp(Challenge $challenge): void
    {
        $challenge->markGivenUp();

        $this->em->flush();

        $this->tryCompleteRun($challenge->getRun());
    }


    private function tryCompleteRun(Run $run): void
    {
        if ($run->isCompleted()) {
            return;
        }

        if (null !== $this->challengeRepository->findNextPending($run)) {
            return;
        }

        $run->complete();
        $this->em->flush();

        $this->dispatcher->dispatch(new RunCompletedEvent($run));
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
        if (!$run->isCompleted()) {
            throw new \LogicException('Cannot review an incomplete run.');
        }

        $topicEngine = $this->engineResolver->resolve($run->getTopic());
        $reviews = [];

        foreach ($run->getChallenges() as $challenge) {
            $solution = $topicEngine->getSolution($challenge->getQuestion());
            $reviews[] = new ChallengeReview($challenge, $solution);
        }

        return new RunReview($run, $reviews);
    }


    public function getRunWithDetails(int $runId): ?Run
    {
        return $this->runRepository->findWithAllDetails($runId);
    }
}



//   ChallengeRepository — тільки читання без побічних ефектів. У Doctrine репозиторій має поводитися як звичайна колекція в пам'яті: ти питаєш «дай мені питання зі статусом Revealed» або «дай наступне Pending». Репозиторій ніколи не повинен сам змінювати сутність чи викликати flush(), інакше звичайний find*-метод почне таємно писати в базу. Залишити два окремі методи (findRevealed і findNextPending) — найчистіше рішення, об'єднувати їх не треба.
//
//   Challenge (Entity) — захист власної цілісності. Сутність відповідає лише за себе: метод $challenge->reveal() гарантує, що перейти в Revealed можна тільки зі стану Pending і в цей момент фіксується час. При цьому сама сутність нічого не знає про сусідні питання в черзі.
//
//   RunService — диригент бізнес-сценарію. Саме сервіс знає правило проходження тесту: «спершу перевір, чи не висить уже відкрите питання; якщо ні — візьми наступне з черги, переведи його в Revealed і збережи в базу». Він з'єднує пошук у репозиторії та зміну стану в сутності.
//
//   RunController — тонка точка входу HTTP. Контролер узагалі не знає про існування статусів Pending чи Revealed. Він просто каже сервісу: «дай поточне питання для цього Run», і якщо сервіс повернув null — робить редірект на підсумок тесту.


// Репозиторій живе не тому, що без нього не можна написати код, а тому, що він рятує кодову базу від розростання в монолітну локшину.
//
// Це офіційне, стандартизоване місце у фреймворку для відповіді на одне єдине питання: «Як саме ми дістаємо ці дані з бази?»,
// щоб controller думав лише про те, що показати користувачеві, а entity — про те, хреном чи добром володіти станом.
