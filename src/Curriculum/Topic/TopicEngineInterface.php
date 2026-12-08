<?php

declare(strict_types=1);

namespace App\Curriculum\Topic;

use App\Curriculum\Dto\Answer;
use App\Curriculum\Dto\CheckResult;
use App\Curriculum\Dto\QuestionSolution;
use App\Curriculum\Entity\Question;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag]
interface TopicEngineInterface
{
    /**
     * @return list<Question>
     */
    public function prepareQuestions(int $limit = 10): array;

    public function checkAnswer(Question $question, Answer $answer): CheckResult;

    public function getSolution(Question $question): QuestionSolution;
}
