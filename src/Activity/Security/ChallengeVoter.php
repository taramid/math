<?php

declare(strict_types=1);

namespace App\Activity\Security;

use App\Activity\Entity\Challenge;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AccessDecisionManagerInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * @extends Voter<string, Challenge>
 */
final class ChallengeVoter extends Voter
{
    public const string ACCESS = 'CHALLENGE_ACCESS';


    public function __construct(
        private readonly AccessDecisionManagerInterface $decisionManager,
    ) {}


    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::ACCESS === $attribute && $subject instanceof Challenge;
    }


    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        return $this->decisionManager->decide(
            $token,
            [RunVoter::ACCESS],
            $subject->getRun(),
        );
    }
}
