<?php

declare(strict_types=1);

namespace App\Tests\unit\User\Infrastructure\Doctrine\Entity\Event;

use App\User\Domain\Event\UserConfirmedEmailEvent;
use App\User\Domain\Event\UserPasswordWasChangedEvent;
use App\User\Domain\Event\UserWasCreatedEvent;
use App\User\Domain\Event\UserWasMarkedToBeRemovedEvent;
use App\User\Domain\Event\UserWasUnmarkedToBeRemovedEvent;
use App\User\Infrastructure\Doctrine\Entity\Event\UserEventMap;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \UserEventMap
 */
final class UserEventMapTest extends TestCase
{
    public function testUserEventMapValuesAreCorrect(): void
    {
        self::assertSame([
            'user_was_created' => UserWasCreatedEvent::class,
            'user_confirmed_email' => UserConfirmedEmailEvent::class,
            'user_password_changed' => UserPasswordWasChangedEvent::class,
            'user_was_marked_to_be_removed' => UserWasMarkedToBeRemovedEvent::class,
            'user_was_unmarked_to_be_removed' => UserWasUnmarkedToBeRemovedEvent::class,
        ], UserEventMap::USER_EVENT_MAP);
    }
}
