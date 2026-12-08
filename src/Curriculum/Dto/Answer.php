<?php

declare(strict_types=1);

namespace App\Curriculum\Dto;

final readonly class Answer
{
    /**
     * @param list<int> $optionIds
     */
    public function __construct(
        public ?string $text = null,
        public array $optionIds = [],
    ) {}
}
