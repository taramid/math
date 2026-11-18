<?php

declare(strict_types=1);

namespace App\Activity\Entity;

use App\Activity\RunRepository;
use App\Curriculum\Entity\Topic;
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

    // todo: Student or Guest (whatever)

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Topic $topic;

    /**
     * @var Collection<int, Challenge>
     */
    #[ORM\OneToMany(targetEntity: Challenge::class, mappedBy: 'run')]
    private Collection $challenges;

    public function __construct(Topic $topic)
    {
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
