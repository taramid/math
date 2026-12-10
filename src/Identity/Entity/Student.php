<?php

declare(strict_types=1);

namespace App\Identity\Entity;

use App\Identity\StudentRepository;
use App\Identity\UserRole;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: StudentRepository::class)]
class Student implements UserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    /**
     * @var Collection<int, AuthToken>
     */
    #[ORM\OneToMany(targetEntity: AuthToken::class, mappedBy: 'student')]
    private Collection $authTokens;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->authTokens = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserIdentifier(): string
    {
        if (null === $this->id) {
            throw new \LogicException('Student has no id yet.');
        }

        return (string) $this->id;
    }

    public function getRoles(): array
    {
        return [UserRole::Student->value];
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    /**
     * @return Collection<int, AuthToken>
     */
    public function getAuthTokens(): Collection
    {
        return $this->authTokens;
    }
}
