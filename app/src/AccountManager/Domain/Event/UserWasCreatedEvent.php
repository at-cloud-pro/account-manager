<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Event;

use App\AccountManager\Domain\Service\UserFactory\UserRegistrationSource;
use App\AccountManager\Infrastructure\Doctrine\Entity\Event\UserEvent;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
final class UserWasCreatedEvent extends UserEvent
{
    public function __construct(User $user, string $email, UserRegistrationSource $source, \DateTimeImmutable $changedAt)
    {
        $payload = [
            'email' => $email,
            'source' => $source,
        ];

        parent::__construct($user, $payload, $changedAt);
    }
}
