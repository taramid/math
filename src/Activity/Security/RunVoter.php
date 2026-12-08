<?php

declare(strict_types=1);

namespace App\Activity\Security;

use App\Activity\Entity\Run;
use App\Identity\Entity\Student;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * @extends Voter<string, Run>
 */
final class RunVoter extends Voter
{
    public const string ACCESS = 'RUN_ACCESS';


    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::ACCESS === $attribute && $subject instanceof Run;
    }


    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $student = $token->getUser();

        return $student instanceof Student && $subject->isOwnedBy($student);
    }
}
