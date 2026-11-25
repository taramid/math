<?php

declare(strict_types=1);

namespace App\Curriculum\Topic;

use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;
use Symfony\Component\Uid\Uuid;

#[AutoconfigureTag]
interface NativeTopicEngineInterface extends TopicEngineInterface
{
    public function seed(): void;
}
