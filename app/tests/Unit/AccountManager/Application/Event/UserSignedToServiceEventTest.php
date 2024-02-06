<?php

declare(strict_types=1);

namespace App\Tests\Unit\AccountManager\Application\Event;

use App\AccountManager\Application\Event\UserSignedInToServiceEvent;
use Monolog\Test\TestCase;
use Symfony\Component\Uid\Uuid;

final class UserSignedToServiceEventTest extends TestCase
{
    public function testConstructor(): void
    {
        $event = new UserSignedInToServiceEvent(
            Uuid::fromString('a710e2ce-5801-45d5-a923-ce1d74783cd5')
        );

        $this->assertEquals(Uuid::fromString('a710e2ce-5801-45d5-a923-ce1d74783cd5'), $event->profileId);
        $this->assertEqualsWithDelta(new \DateTimeImmutable(), $event->occurredOn, 1);
    }
}
