<?php

declare(strict_types=1);

namespace App\Curriculum\Topic\Native;

use App\Common\Contract\UpdateTaskInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireIterator;

final readonly class NativeTopicSeeder implements UpdateTaskInterface
{
    /** @param iterable<string, NativeTopicEngineInterface> $engines */
    public function __construct(
        #[AutowireIterator(NativeTopicEngineInterface::class, indexAttribute: 'TOPIC_ID')]
        private iterable $engines,
    ) {}

    public function update(): void
    {
        $engines = iterator_to_array($this->engines);

        ksort($engines);

        foreach ($engines as $engine) {
            $engine->seed();
        }
    }
}
