<?php

declare(strict_types=1);

namespace App\Curriculum\Topic;

use App\Common\Event\UpdateTaskEvent;
use App\Curriculum\Dto\Answer;
use App\Curriculum\Dto\CheckResult;
use App\Curriculum\Dto\QuestionSolution;
use App\Curriculum\Entity\Option;
use App\Curriculum\Entity\Question;
use App\Curriculum\Entity\Topic;
use App\Curriculum\QuestionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Uid\Uuid;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;


abstract class AbstractNativeTopicEngine implements NativeTopicEngineInterface
{
    public const string TOPIC_ID = '';
    public const string TRANSLATION_KEY = '';

    public function __construct(
        protected readonly EntityManagerInterface $em,
        protected readonly QuestionRepository $questionRepository,
        private readonly EventDispatcherInterface $eventDispatcher,
    ) {}


    /** @return iterable<NativeQuestionDraft> */
    abstract protected function questions(): iterable;


    public static function getNativeTopicId(): string
    {
        return static::TOPIC_ID;
    }


    public static function getTranslationKey(): string
    {
        return static::TRANSLATION_KEY;
    }


    public function seed(): void
    {
        if ('' === static::TOPIC_ID || '' === static::TRANSLATION_KEY) {
            throw new \LogicException(static::class.' must define TOPIC_ID and TRANSLATION_KEY.');
        }

        $id = Uuid::fromString(static::getNativeTopicId());

        if ($this->em->find(Topic::class, $id)) {
            return;
        }

        $this->em->wrapInTransaction(function () use ($id) {
            $topic = new Topic($id);
            $topic->setTranslationKey(static::getTranslationKey());
            $this->em->persist($topic);

            $questions = iterator_to_array($this->questions());
            $count = count($questions);

            foreach ($questions as $q) {
                $question = new Question($topic, $q->text, $q->difficulty);
                $this->em->persist($question);
                $this->em->persist(new Option($question, (string) $q->answer, correct: true));
            }

            $this->em->flush();

            $this->eventDispatcher->dispatch(
                new UpdateTaskEvent(static::class, 0 < $count ? "$count questions" : '')
            );
        });
    }


    public function prepareQuestions(int $limit = 10): array
    {
        return $this->questionRepository->findRandomByTopicId(
            Uuid::fromString(static::getNativeTopicId()),
            $limit
        );
    }


    public function checkAnswer(Question $question, Answer $answer): CheckResult
    {
        if (null === $answer->text) {
            return CheckResult::wrong('');
        }

        // todo: leading zero (e.g. 008) does not work
        $givenAnswer = filter_var($answer->text, FILTER_VALIDATE_INT);

        if (false === $givenAnswer) {
            return CheckResult::wrong($answer->text);
        }

        if ((int) $question->getSingleCorrectOption()->getText() === $givenAnswer) {
            return CheckResult::correct();
        }

        return CheckResult::wrong((string) $givenAnswer);
    }


    public function getSolution(Question $question): QuestionSolution
    {
        return QuestionSolution::fromNativeQuestion($question);
    }
}
