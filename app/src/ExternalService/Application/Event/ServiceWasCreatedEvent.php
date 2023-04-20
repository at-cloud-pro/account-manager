<?php

declare(strict_types=1);

namespace App\ExternalService\Application\Event;

use Symfony\Component\Uid\Uuid;

final readonly class ServiceWasCreatedEvent
{
    public Uuid $serviceId;
    public \DateTimeImmutable $occurredOn;

    public function __construct(Uuid $serviceId, \DateTimeImmutable $occurredOn)
    {
        $this->serviceId = $serviceId;
        $this->occurredOn = $occurredOn;
    }
}
