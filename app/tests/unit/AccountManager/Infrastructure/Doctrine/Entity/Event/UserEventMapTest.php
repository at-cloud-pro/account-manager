<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Infrastructure\Doctrine\Entity\Event;

use App\AccountManager\Domain\Event\UserConfirmedEmailEvent;
use App\AccountManager\Domain\Event\UserPasswordWasChangedEvent;
use App\AccountManager\Domain\Event\UserWasCreatedEvent;
use App\AccountManager\Domain\Event\UserWasMarkedToBeRemovedEvent;
use App\AccountManager\Domain\Event\UserWasUnmarkedToBeRemovedEvent;
use App\AccountManager\Infrastructure\Doctrine\Entity\Event\UserEventMap;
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
