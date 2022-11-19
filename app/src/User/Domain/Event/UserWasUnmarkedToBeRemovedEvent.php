<?php

declare(strict_types=1);

namespace App\User\Domain\Event;

use App\User\Infrastructure\Doctrine\Entity\Event\UserEvent;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
final class UserWasUnmarkedToBeRemovedEvent extends UserEvent
{
    public function __construct(User $user, User $initiator, DateTimeImmutable $changedAt)
    {
        $initiator = [
            'name' => $initiator->getName(),
            'id' => $initiator->getId(),
        ];

        $payload = [
            'initiator' => $initiator,
        ];

        parent::__construct($user, $payload, $changedAt);
    }
}
