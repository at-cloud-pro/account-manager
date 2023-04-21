<?php

declare(strict_types=1);

namespace App\ExternalService\Application\Event;

use Symfony\Component\Uid\Uuid;

final readonly class ServiceWasCreatedEvent
{
    public Uuid $serviceId;
    public Uuid $ownerId;
    public \DateTimeImmutable $occurredOn;

    public function __construct(Uuid $serviceId, Uuid $ownerId, \DateTimeImmutable $occurredOn)
    {
        $this->serviceId = $serviceId;
        $this->ownerId = $ownerId;
        $this->occurredOn = $occurredOn;
    }
}
