<?php

declare(strict_types=1);

namespace App\Activity\Event;

use App\Activity\Entity\Run;

final readonly class RunCompletedEvent
{
    public function __construct(
        public Run $run,
    ) {}
}
