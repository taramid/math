<?php

declare(strict_types=1);

namespace App\Curriculum\Dto;

use App\Curriculum\Entity\Question;

final readonly class QuestionSolution
{
    private function __construct(
        public string $questionText,
        public ?string $correctAnswer = null,
        // public array $options = [],
    ) {}

    public static function fromNativeQuestion(Question $question): self
    {
        return new self(
            questionText: $question->getText(),
            correctAnswer: $question->getSingleCorrectOption()->getText(),
        );
    }
}
