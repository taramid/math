<?php

declare(strict_types=1);

namespace App\Activity\Entity;

use App\Activity\ChallengeRepository;
use App\Activity\Enum\ChallengeStatus;
use App\Activity\Exception\ChallengeAlreadyResolvedException;
use App\Activity\Exception\ChallengeNotRevealedException;
use App\Curriculum\Entity\Question;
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

    #[ORM\ManyToOne(inversedBy: 'challenges')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Run $run;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Question $question;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $revealedAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $submittedAt = null;

    public function __construct(Run $run, Question $question)
    {
        $this->run = $run;
        $this->question = $question;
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

    public function submitCorrect(): void
    {
        $this->assertRevealed();
        $this->status = ChallengeStatus::Correct;
        $this->submittedAt = new \DateTimeImmutable();
    }

    public function submitWrong(string $answer): void
    {
        $this->assertRevealed();
        $this->status = ChallengeStatus::Wrong;
        $this->wrongAnswer = $answer;
        $this->submittedAt = new \DateTimeImmutable();
    }

    public function giveUp(): void
    {
        $this->assertRevealed();
        $this->status = ChallengeStatus::GivenUp;
        $this->submittedAt = new \DateTimeImmutable();
    }

    public function getWrongAnswer(): ?string
    {
        return $this->wrongAnswer;
    }

    public function getRevealedAt(): ?\DateTimeImmutable
    {
        return $this->revealedAt;
    }

    public function getSubmittedAt(): ?\DateTimeImmutable
    {
        return $this->submittedAt;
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
            throw new ChallengeAlreadyResolvedException();
        }
    }

    private function assertRevealed(): void
    {
        if (ChallengeStatus::Pending === $this->status) {
            throw new ChallengeNotRevealedException();
        }

        // todo: can we check submittedAt isn't null instead ?

        if (ChallengeStatus::Revealed !== $this->status) {
            throw new ChallengeAlreadyResolvedException();
        }
    }
}
