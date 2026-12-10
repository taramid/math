<?php

declare(strict_types=1);

namespace App\Common\Event;

final readonly class UpdateTaskEvent
{
    /**
     * @param class-string $taskName
     */
    public function __construct(
        public string $taskName,
        public string $message,
    ) {}
}
