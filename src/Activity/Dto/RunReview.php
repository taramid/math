<?php

declare(strict_types=1);

namespace App\Activity\Dto;

use App\Activity\Entity\Run;
use App\Activity\Enum\ChallengeStatus;

final readonly class RunReview
{
    public int $totalCount;
    public int $correctCount;
    public float $totalThinkingTime;

    /**
     * @param list<ChallengeReview> $challenges
     */
    public function __construct(
        public Run $run,
        public array $challenges,
    ) {
        $this->totalCount = count($challenges);

        $correct = 0;
        $thinkingTime = 0.0;

        foreach ($challenges as $review) {
            if (ChallengeStatus::Correct === $review->challenge->getStatus()) {
                ++$correct;
            }

            $thinkingTime += min($review->challenge->getThinkingTime() ?? 0.0, 60.0);
        }

        $this->correctCount = $correct;
        $this->totalThinkingTime = round($thinkingTime, 1);
    }
}
