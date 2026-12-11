<?php

declare(strict_types=1);

namespace App\Curriculum\Topic;

use App\Curriculum\Dto\Answer;
use App\Curriculum\Dto\CheckResult;
use App\Curriculum\Dto\QuestionSolution;
use App\Curriculum\Entity\Question;
use App\Curriculum\Entity\Topic;

final class ChoiceEngine implements TopicEngineInterface
{
    /** @return list<Question> */
    public function prepareQuestions(Topic $topic, int $limit = 10): array
    {
        return [];
    }


    public function checkAnswer(Question $question, Answer $answer): CheckResult
    {
        return CheckResult::correct();
    }


    public function getSolution(Question $question): QuestionSolution
    {
        throw new \LogicException('Not implemented yet.');
    }
}
