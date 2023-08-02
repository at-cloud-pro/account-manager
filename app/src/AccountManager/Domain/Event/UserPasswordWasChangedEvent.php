<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Event;

use App\AccountManager\Infrastructure\Doctrine\Entity\Event\UserEvent;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
final class UserPasswordWasChangedEvent extends UserEvent
{
    public function __construct(User $user, \DateTimeImmutable $changedAt)
    {
        parent::__construct($user, [], $changedAt);
    }
}
