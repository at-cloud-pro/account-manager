<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Application\Event\Listener;

use App\AccountManager\Application\Event\Listener\SendEmailWhenUserRevokesTwoFactorAuthorizationListener;
use App\AccountManager\Application\Event\UserRevokedTwoFactorAuthorizationEvent;
use App\AccountManager\Domain\Service\Mailer\TwoFactorAuthorizationRevokedEmailBuilderInterface;
use App\AccountManager\Domain\Store\UserStoreInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use PHPUnit\Framework\TestCase;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Uid\Uuid;

final class SendEmailWhenUserRevokesTwoFactorAuthorizationListenerTest extends TestCase
{
    public function testInvoke(): void
    {
        $mailerMock = $this->createMock(MailerInterface::class);
        $userStoreMock = $this->createMock(UserStoreInterface::class);
        $emailBuilderMock = $this->createMock(TwoFactorAuthorizationRevokedEmailBuilderInterface::class);
        $userMock = $this->createMock(User::class);
        $templatedEmailMock = $this->createMock(TemplatedEmail::class);

        $userMock
            ->method('getId')
            ->willReturn(Uuid::fromString('28cc3a19-7cfa-4402-9d12-1061a4667adf'))
        ;

        $userStoreMock
            ->method('get')
            ->with(Uuid::fromString('28cc3a19-7cfa-4402-9d12-1061a4667adf'))
            ->willReturn($userMock)
        ;

        $emailBuilderMock
            ->method('build')
            ->with($userMock, new \DateTimeImmutable('2024-01-01 00:00:00'))
            ->willReturn($templatedEmailMock)
        ;

        $mailerMock
            ->expects(self::once())
            ->method('send')
            ->with($templatedEmailMock)
        ;

        $event = new UserRevokedTwoFactorAuthorizationEvent(Uuid::fromString('28cc3a19-7cfa-4402-9d12-1061a4667adf'), new \DateTimeImmutable('2024-01-01 00:00:00'));
        $sut = new SendEmailWhenUserRevokesTwoFactorAuthorizationListener($mailerMock, $userStoreMock, $emailBuilderMock);

        $sut($event);
    }
}
