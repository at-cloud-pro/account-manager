<?php

declare(strict_types=1);

namespace App\User\Domain\Events;

use DateTimeImmutable;
use Symfony\Component\Uid\Uuid;

final class UserPasswordChanged
{
    public readonly Uuid $userId;
    public readonly DateTimeImmutable $changedAt;

    public function __construct(Uuid $userId, DateTimeImmutable $changedAt)
    {
        $this->changedAt = $changedAt;
        $this->userId = $userId;
    }
}
