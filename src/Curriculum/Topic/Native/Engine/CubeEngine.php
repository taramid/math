<?php

declare(strict_types=1);

namespace App\Curriculum\Topic\Native\Engine;

use App\Curriculum\Topic\Native\AbstractNativeTopicEngine;
use App\Curriculum\Topic\Native\NativeQuestion;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

#[AsTaggedItem(index: self::TOPIC_ID)]
final class CubeEngine extends AbstractNativeTopicEngine
{
    public const string TOPIC_ID = '01a1d02a-d7ce-7732-99c3-ce66ae23fd28';
    public const string TRANSLATION_KEY = 'cubes';

    protected function getQuestionBank(): iterable
    {
        for ($a = 2; $a <= 9; ++$a) {

            yield new NativeQuestion("$a ^ 3", $a ** 3);
        }
    }
}
