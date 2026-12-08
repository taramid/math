<?php

namespace App\Activity\Enum;

enum ChallengeStatus: string
{
    case Pending = 'pending';
    case Revealed = 'revealed';
    case Correct = 'correct';
    case Wrong = 'wrong';
    case GivenUp = 'given_up';
}
