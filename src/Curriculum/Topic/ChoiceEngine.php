<?php

declare(strict_types=1);

namespace App\Curriculum\Topic;

class ChoiceEngine implements TopicEngineInterface
{
    public function prepareQuestions(int $limit = 10): array
    {
        return [];
    }
}
