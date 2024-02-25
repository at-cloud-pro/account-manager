<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Event;

use Symfony\Component\Uid\Uuid;

final readonly class UserWasCreatedEvent
{
    public function __construct(
        public Uuid $id,
        public string $name,
        public string $email,
        public \DateTimeImmutable $createdAt
    ) {}
}
