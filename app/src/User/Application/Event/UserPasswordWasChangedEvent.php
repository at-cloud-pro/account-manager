<?php

declare(strict_types=1);

namespace App\User\Application\Event;

use DateTimeImmutable;
use Symfony\Component\Uid\Uuid;

final class UserPasswordWasChangedEvent
{
    public Uuid $userId;
    public readonly \DateTimeImmutable $occurredOn;

    public function __construct(Uuid $userId, DateTimeImmutable $occurredOn)
    {
        $this->userId = $userId;
        $this->occurredOn = $occurredOn;
    }
}
