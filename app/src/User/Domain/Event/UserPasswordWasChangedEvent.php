<?php

declare(strict_types=1);

namespace App\User\Domain\Event;

use App\User\Infrastructure\Doctrine\Entity\Event\UserEvent;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
final class UserPasswordWasChangedEvent extends UserEvent
{
    public function __construct(User $user, DateTimeImmutable $changedAt)
    {
        parent::__construct($user, [], $changedAt);
    }
}
