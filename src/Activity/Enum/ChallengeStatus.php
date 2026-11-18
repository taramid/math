<?php

namespace App\Activity\Enum;

enum ChallengeStatus: string
{
    case Pending = 'pending';
    case Correct = 'correct';
    case Wrong = 'wrong';
    case GivenUp = 'given_up';
}
