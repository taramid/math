<?php

declare(strict_types=1);

namespace App\Curriculum\Topic;

use App\Curriculum\Entity\Topic;
use App\Curriculum\Topic\Native\NativeTopicEngineInterface;
use Psr\Container\ContainerInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireLocator;

final readonly class TopicEngineResolver
{
    public function __construct(
        #[AutowireLocator(NativeTopicEngineInterface::class)]
        private ContainerInterface $nativeEngines,
        private ChoiceEngine $choiceEngine,
    ) {}


    public function resolve(Topic $topic): TopicEngineInterface
    {
        $topicId = (string) $topic->getId();

        if ($this->nativeEngines->has($topicId)) {
            return $this->nativeEngines->get($topicId);
        }

        return $this->choiceEngine;
    }
}
