<?php

declare(strict_types=1);

namespace App\Activity\Dto;

use App\Activity\Entity\Challenge;
use App\Curriculum\Dto\QuestionSolution;

final readonly class ChallengeReview
{
    public function __construct(
        public Challenge $challenge,
        public QuestionSolution $solution,
    ) {
        if (null === $challenge->getResolvedAt()) {
            throw new \LogicException('Cannot review an unresolved challenge.');
        }
    }
}
