<?php

declare(strict_types=1);

namespace App\Curriculum\Topic;

use App\Curriculum\Dto\Answer;
use App\Curriculum\Dto\CheckResult;
use App\Curriculum\Dto\QuestionSolution;
use App\Curriculum\Entity\Question;

class ChoiceEngine implements TopicEngineInterface
{
    public function prepareQuestions(int $limit = 10): array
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
