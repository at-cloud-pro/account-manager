<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Event;

use Symfony\Component\Uid\Uuid;

final class UserRevokedTwoFactorAuthorizationEvent
{
    public Uuid $userId;
    public readonly \DateTimeImmutable $occurredOn;

    public function __construct(Uuid $userId, \DateTimeImmutable $occurredOn)
    {
        $this->userId = $userId;
        $this->occurredOn = $occurredOn;
    }
}
