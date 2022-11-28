<?php

declare(strict_types=1);

namespace App\Tests\unit\User\Infrastructure\Doctrine\Entity;

use App\Tests\helper\mock\MockUserFactory;
use App\User\Domain\Event\UserWasMarkedToBeRemovedEvent;
use Faker\Extension\UuidExtension;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\User\Infrastructure\Doctrine\Entity\User\User
 */
final class UserTest extends TestCase
{
    public function testUserCanBeMarkedForRemoval(): void
    {
        $user = MockUserFactory::getFirst();
        $user2 = MockUserFactory::getSecond();

        self::assertCount(1, $user->getUserEvents());
        $user->markAccountForRemoval($user2);

        $events = $user->getUserEvents();
        self::assertCount(2, $events);

        $event = $events[1];
        self::assertInstanceOf(UserWasMarkedToBeRemovedEvent::class, $event);
        self::assertEquals(Uuid::fromString('00000000-0000-0002-0000-000000000000'), $event->getPayload()['initiator']['id']);
        self::assertEquals('Mock test user 2', $event->getPayload()['initiator']['name']);

    }
}
