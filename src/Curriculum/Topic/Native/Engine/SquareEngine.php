<?php

declare(strict_types=1);

namespace App\Curriculum\Topic\Native\Engine;

use App\Curriculum\Topic\Native\AbstractNativeTopicEngine;
use App\Curriculum\Topic\Native\NativeQuestion;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

#[AsTaggedItem(index: self::TOPIC_ID)]
final class SquareEngine extends AbstractNativeTopicEngine
{
    public const string TOPIC_ID = '01a1d014-be9d-7a4b-82e1-308179c0394f';
    public const string TRANSLATION_KEY = 'squares';

    protected function getQuestionBank(): iterable
    {
        for ($a = 11; $a <= 20; ++$a) {

            yield new NativeQuestion("$a ^ 2", $a ** 2);
        }
    }
}
