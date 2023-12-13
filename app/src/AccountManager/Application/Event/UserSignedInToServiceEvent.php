<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Event;

use Symfony\Component\Uid\Uuid;

final readonly class UserSignedInToServiceEvent
{
    public Uuid $profileId;
    public \DateTimeImmutable $occurredOn;

    public function __construct(Uuid $profileId)
    {
        $this->profileId = $profileId;
        $this->occurredOn = new \DateTimeImmutable();
    }
}
