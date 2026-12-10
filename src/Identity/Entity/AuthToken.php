<?php

declare(strict_types=1);

namespace App\Identity\Entity;

use App\Identity\AuthTokenRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AuthTokenRepository::class)]
final class AuthToken
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    public function __construct(
        #[ORM\Column(length: 64, unique: true)]
        private readonly string $hash,

        #[ORM\Column]
        private \DateTimeImmutable $expiresAt,

        #[ORM\ManyToOne(inversedBy: 'authTokens')]
        #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
        private readonly Student $student,
    ) {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getHash(): string
    {
        return $this->hash;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getExpiresAt(): \DateTimeImmutable
    {
        return $this->expiresAt;
    }

    public function setExpiresAt(\DateTimeImmutable $expiresAt): static
    {
        $this->expiresAt = $expiresAt;

        return $this;
    }

    public function getStudent(): Student
    {
        return $this->student;
    }
}
