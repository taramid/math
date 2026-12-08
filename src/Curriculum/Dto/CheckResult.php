<?php

declare(strict_types=1);

namespace App\Curriculum\Dto;

final readonly class CheckResult
{
    private function __construct(
        public bool $isCorrect,
        public ?string $wrongAnswer = null,
    ) {}

    public static function correct(): self
    {
        return new self(true);
    }

    public static function wrong(?string $wrongAnswer): self
    {
        return new self(false, $wrongAnswer);
    }
}
