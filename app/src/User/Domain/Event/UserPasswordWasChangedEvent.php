<?php

declare(strict_types=1);

namespace App\User\Domain\Event;

use App\User\Infrastructure\Doctrine\Entity\User;
use App\User\Infrastructure\Doctrine\Entity\UserEvent;
use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
final class UserPasswordWasChangedEvent extends UserEvent
{
    public function __construct(User $userToBeMarked, DateTimeImmutable $changedAt)
    {
        parent::__construct($userToBeMarked, [], $changedAt);
    }
}
