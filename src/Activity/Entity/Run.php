<?php

declare(strict_types=1);

namespace App\Activity\Entity;

use App\Activity\RunRepository;
use App\Curriculum\Entity\Topic;
use App\Identity\Entity\Student;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RunRepository::class)]
class Run
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $completedAt = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Student $student;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Topic $topic;

    /**
     * @var Collection<int, Challenge>
     */
    #[ORM\OneToMany(targetEntity: Challenge::class, mappedBy: 'run')]
    #[ORM\OrderBy(['id' => \SortDirection::Ascending])]
    private Collection $challenges;

    public function __construct(Student $student, Topic $topic)
    {
        $this->student = $student;
        $this->topic = $topic;
        $this->createdAt = new \DateTimeImmutable();
        $this->challenges = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function complete(): void
    {
        if (null !== $this->completedAt) {
            throw new \LogicException('Run is already completed.');
        }

        $this->completedAt = new \DateTimeImmutable();
    }

    public function isCompleted(): bool
    {
        return null !== $this->completedAt;
    }

    public function getCompletedAt(): ?\DateTimeImmutable
    {
        return $this->completedAt;
    }

    public function getStudent(): Student
    {
        return $this->student;
    }

    public function isOwnedBy(Student $student): bool
    {
        $studentId = $student->getId();

        return null !== $studentId && $this->student->getId() === $studentId;
    }

    public function getTopic(): Topic
    {
        return $this->topic;
    }

    /**
     * @return Collection<int, Challenge>
     */
    public function getChallenges(): Collection
    {
        return $this->challenges;
    }
}
