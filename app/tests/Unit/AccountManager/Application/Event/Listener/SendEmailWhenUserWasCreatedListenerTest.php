<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Application\Event\Listener;

use App\AccountManager\Application\Event\Listener\SendEmailWhenUserWasCreatedListener;
use App\AccountManager\Application\Event\UserWasCreatedEvent;
use App\AccountManager\Domain\Service\EmailVerification\ConfirmationEmailSenderInterface;
use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\Uuid;

final class SendEmailWhenUserWasCreatedListenerTest extends TestCase
{
    public function testInvoke(): void
    {
        $userStoreMock = $this->createMock(UserStoreInterface::class);
        $emailSenderMock = $this->createMock(ConfirmationEmailSenderInterface::class);
        $userMock = $this->createMock(User::class);

        $userMock
            ->method('getId')
            ->willReturn(Uuid::fromString('28cc3a19-7cfa-4402-9d12-1061a4667adf'))
        ;

        $userStoreMock
            ->method('get')
            ->with(Uuid::fromString('28cc3a19-7cfa-4402-9d12-1061a4667adf'))
            ->willReturn($userMock)
        ;

        $emailSenderMock
            ->expects($this->once())
            ->method('sendVerificationEmail')
            ->with($userMock)
        ;

        $event = new UserWasCreatedEvent(
            Uuid::fromString('28cc3a19-7cfa-4402-9d12-1061a4667adf'),
            'John Doe',
            'john.doe@example.com',
            new \DateTimeImmutable('2024-01-01 00:00:00')
        );

        $sut = new SendEmailWhenUserWasCreatedListener($userStoreMock, $emailSenderMock);
        $sut($event);
    }
}
