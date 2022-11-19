<?php

declare(strict_types=1);

namespace App\Common\Infrastructure\Doctrine\Entity;

use App\Common\Infrastructure\Doctrine\Repository\VerifyEmailCodeRepository;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VerifyEmailCodeRepository::class)]
class VerifyEmailCode
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int|null $id = null;

    #[ORM\Column(length: 6)]
    private string $code;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private User $user;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    private \DateTimeImmutable|null $usedAt = null;

    public function __construct(string $code, User $user, DateTimeImmutable $createdAt)
    {
        $this->code = $code;
        $this->user = $user;
        $this->createdAt = $createdAt;
    }

    public function getId(): int|null
    {
        return $this->id;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getCreatedAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUsedAt(): DateTimeImmutable|null
    {
        return $this->usedAt;
    }

    public function markUsed(DateTimeImmutable $now): void
    {
        $this->usedAt = $now;
    }
}
