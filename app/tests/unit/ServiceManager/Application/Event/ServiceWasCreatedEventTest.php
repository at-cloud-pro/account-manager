<?php

declare(strict_types=1);

namespace App\Tests\unit\ServiceManager\Application\Event;

use App\ServiceManager\Application\Event\ServiceWasCreatedEvent;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\ServiceManager\Application\Event\ServiceWasCreatedEvent
 */
final class ServiceWasCreatedEventTest extends TestCase
{
    public function testServiceWasCreatedEventProperties(): void
    {
        $event = new ServiceWasCreatedEvent(
            Uuid::fromString('b79b57b2-5cdf-4bc3-af55-acace5b03142'),
            Uuid::fromString('1a53299e-dce6-4904-9cf1-f9ae7d48f82b'),
            new \DateTimeImmutable('01-01-2023 12:00:00')
        );

        $this->assertEquals(Uuid::fromString('b79b57b2-5cdf-4bc3-af55-acace5b03142'), $event->serviceId);
        $this->assertEquals(Uuid::fromString('1a53299e-dce6-4904-9cf1-f9ae7d48f82b'), $event->ownerId);
        $this->assertEquals(new \DateTimeImmutable('01-01-2023 12:00:00'), $event->occurredOn);
    }
}
