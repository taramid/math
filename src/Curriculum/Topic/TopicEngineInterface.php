<?php

declare(strict_types=1);

namespace App\Curriculum\Topic;

use App\Curriculum\Entity\Question;
use Symfony\Component\DependencyInjection\Attribute\AutoconfigureTag;

#[AutoconfigureTag]
interface TopicEngineInterface
{
    /**
     * @return list<Question>
     */
    public function prepareQuestions(int $limit = 10): array;
}
