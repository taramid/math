<?php

declare(strict_types=1);

namespace App\Curriculum\Topic;

use Symfony\Component\DependencyInjection\Attribute\AsTaggedItem;

#[AsTaggedItem(index: self::TOPIC_ID)]
final class Square30Engine extends AbstractNativeTopicEngine
{
    public const string TOPIC_ID = '01a1d047-0c27-7adb-8efb-fb9cb092d2e7';
    public const string TRANSLATION_KEY = 'squares-30';

    protected function getQuestionBank(): iterable
    {
        for ($a = 21; $a <= 30; ++$a) {

            yield new NativeQuestionDraft("$a ^ 2", $a ** 2);
        }
    }
}
