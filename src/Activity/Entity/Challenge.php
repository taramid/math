<?php

declare(strict_types=1);

namespace App\Activity\Entity;

use App\Activity\ChallengeRepository;
use App\Activity\Enum\ChallengeStatus;
use App\Activity\Exception\ChallengeAlreadyResolvedException;
use App\Activity\Exception\ChallengeNotPendingException;
use App\Activity\Exception\ChallengeNotRevealedException;
use App\Common\Doctrine\Type\DateTimeImmutableMicroType;
use App\Curriculum\Entity\Question;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ChallengeRepository::class)]
#[ORM\UniqueConstraint(fields: ['run', 'question'])]
class Challenge
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(enumType: ChallengeStatus::class)]
    private ChallengeStatus $status = ChallengeStatus::Pending;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $wrongAnswer = null;

    #[ORM\Column(type: DateTimeImmutableMicroType::NAME, nullable: true)]
    private ?\DateTimeImmutable $revealedAt = null;

    #[ORM\Column(type: DateTimeImmutableMicroType::NAME, nullable: true)]
    private ?\DateTimeImmutable $resolvedAt = null;

    /**
     * @param list<int>|null $optionOrder
     */
    public function __construct(
        #[ORM\ManyToOne(inversedBy: 'challenges')]
        #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
        private readonly Run $run,

        #[ORM\ManyToOne]
        #[ORM\JoinColumn(nullable: false)]
        private readonly Question $question,

        #[ORM\Column(type: Types::JSON, nullable: true, options: ['jsonb' => true])]
        private ?array $optionOrder = null,
    ) {
        if (null !== $this->optionOrder) {
            if ([] === $this->optionOrder) {
                throw new \InvalidArgumentException('Option order cannot be empty array; pass null for free-input questions.');
            }

            $this->optionOrder = array_values($this->optionOrder);
        }
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStatus(): ChallengeStatus
    {
        return $this->status;
    }

    public function reveal(): void
    {
        $this->assertPending();
        $this->status = ChallengeStatus::Revealed;
        $this->revealedAt = new \DateTimeImmutable();
    }

    public function markCorrect(): void
    {
        $this->assertRevealed();
        $this->status = ChallengeStatus::Correct;
        $this->resolvedAt = new \DateTimeImmutable();
    }

    public function markWrong(string $answer): void
    {
        $this->assertRevealed();
        $this->status = ChallengeStatus::Wrong;
        $this->wrongAnswer = $answer;
        $this->resolvedAt = new \DateTimeImmutable();
    }

    public function markGivenUp(): void
    {
        $this->assertRevealed();
        $this->status = ChallengeStatus::GivenUp;
        $this->resolvedAt = new \DateTimeImmutable();
    }

    public function isFailed(): bool
    {
        return ChallengeStatus::Wrong === $this->status || ChallengeStatus::GivenUp === $this->status;
    }

    public function getWrongAnswer(): ?string
    {
        return $this->wrongAnswer;
    }

    /**
     * @return list<int>|null
     */
    public function getOptionOrder(): ?array
    {
        return $this->optionOrder;
    }

    public function getRevealedAt(): ?\DateTimeImmutable
    {
        return $this->revealedAt;
    }

    public function getResolvedAt(): ?\DateTimeImmutable
    {
        return $this->resolvedAt;
    }

    public function getThinkingTime(): ?float
    {
        if (null === $this->revealedAt || null === $this->resolvedAt) {
            return null;
        }

        $diff = (float) $this->resolvedAt->format('U.u') - (float) $this->revealedAt->format('U.u');

        return max(0.0, round($diff, 2));
    }

    public function getRun(): Run
    {
        return $this->run;
    }

    public function getQuestion(): Question
    {
        return $this->question;
    }

    private function assertPending(): void
    {
        if (ChallengeStatus::Pending !== $this->status) {
            throw new ChallengeNotPendingException();
        }
    }

    private function assertRevealed(): void
    {
        if (ChallengeStatus::Pending === $this->status) {
            throw new ChallengeNotRevealedException();
        }

        if (ChallengeStatus::Revealed !== $this->status) {
            throw new ChallengeAlreadyResolvedException();
        }
    }
}
