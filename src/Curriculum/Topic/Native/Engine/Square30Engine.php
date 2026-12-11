<?php

declare(strict_types=1);

namespace App\Curriculum\Topic\Native\Engine;

use App\Curriculum\Topic\Native\AbstractNativeTopicEngine;
use App\Curriculum\Topic\Native\NativeQuestion;
use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

#[AsTaggedItem(index: self::TOPIC_ID)]
final class Square30Engine extends AbstractNativeTopicEngine
{
    public const string TOPIC_ID = '01a1d047-0c27-7adb-8efb-fb9cb092d2e7';
    public const string TRANSLATION_KEY = 'squares-30';

    protected function getQuestionBank(): iterable
    {
        for ($a = 21; $a <= 30; ++$a) {

            yield new NativeQuestion("$a ^ 2", $a ** 2);
        }
    }
}
