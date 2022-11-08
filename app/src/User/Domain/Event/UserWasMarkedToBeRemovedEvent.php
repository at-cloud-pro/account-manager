<?php

declare(strict_types=1);

namespace App\User\Domain\Event;

use App\User\Infrastructure\Doctrine\Entity\User;
use App\User\Infrastructure\Doctrine\Entity\UserEvent;
use DateTimeImmutable;

final class UserWasMarkedToBeRemovedEvent extends UserEvent
{
    public function __construct(User $userToBeMarked, User $initiator, DateTimeImmutable $changedAt)
    {
        $initiator = [
            'name' => $initiator->getName(),
            'id' => $initiator->getId(),
        ];

        $payload = [
            'initiator' => $initiator,
        ];

        parent::__construct($userToBeMarked, $payload, $changedAt);
    }
}
