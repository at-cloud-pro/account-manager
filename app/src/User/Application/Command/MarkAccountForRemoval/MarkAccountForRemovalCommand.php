<?php

declare(strict_types=1);

namespace App\User\Application\Command\MarkAccountForRemoval;

use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\Uid\Uuid;

final class MarkAccountForRemovalCommand
{
    public Uuid $userId;

    public function __construct(Uuid $userId)
    {
        $this->userId = $userId;
    }

    public static function fromUser(User $user): self
    {
        return new self($user->getId());
    }
}
