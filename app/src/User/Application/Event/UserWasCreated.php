<?php

declare(strict_types=1);

namespace App\User\Application\Event;

use DateTimeImmutable;
use Symfony\Component\Uid\Uuid;

final class UserWasCreated
{
    public readonly Uuid $id;
    public readonly string $name;
    public readonly string $email;
    public readonly DateTimeImmutable $createdAt;

    public function __construct(Uuid $id, string $name, string $email, DateTimeImmutable $createdAt)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->createdAt = $createdAt;
    }
}
