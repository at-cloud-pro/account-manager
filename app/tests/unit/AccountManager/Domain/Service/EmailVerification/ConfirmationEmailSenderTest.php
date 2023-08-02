<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Domain\Service\EmailVerification;

use App\AccountManager\Domain\Service\EmailVerification\ConfirmationEmailSender;
use App\AccountManager\Infrastructure\Doctrine\Entity\EmailConfirmation\ConfirmEmailCode;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Repository\ConfirmEmailCodeRepository;
use App\Common\Domain\Service\DateTime\DateTimeFactoryInterface;
use App\Common\Domain\Service\RandomNumberGenerator\RandomNumber;
use App\Common\Domain\Service\RandomNumberGenerator\RandomNumberGeneratorInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;

/**
 * @internal
 *
 * @covers \App\AccountManager\Domain\Service\EmailVerification\ConfirmationEmailSender
 */
final class ConfirmationEmailSenderTest extends TestCase
{
    public function testSendVerificationEmail(): void
    {
        $dateTimeFactoryMock = $this->createMock(DateTimeFactoryInterface::class);
        $randomNumberGeneratorMock = $this->createMock(RandomNumberGeneratorInterface::class);
        $repositoryMock = $this->createMock(ConfirmEmailCodeRepository::class);
        $mailerMock = $this->createMock(MailerInterface::class);

        $timeMock = new \DateTimeImmutable('2022-01-01 00:00');

        $dateTimeFactoryMock
            ->method('now')
            ->willReturn($timeMock)
        ;

        $randomNumberGeneratorMock
            ->method('generateAsString')
            ->willReturn(new RandomNumber('123456'))
        ;

        $userMock = $this->createMock(User::class);
        $userMock
            ->method('getName')
            ->willReturn('Test Test')
        ;

        $userMock
            ->method('getEmail')
            ->willReturn('test@example.com')
        ;

        $expectedMail = (new TemplatedEmail())
            ->to(new Address('test@example.com', 'Test Test'))
            ->subject('Confirm an email on your fresh-new account!')
            ->htmlTemplate('emails/confirm_email.html.twig')
            ->context(['name' => 'Test Test', 'code' => '123456'])
        ;

        $expectedEntity = new ConfirmEmailCode('123456', $userMock, $timeMock);

        $mailerMock
            ->expects(self::once())
            ->method('send')
            ->with($expectedMail)
        ;
        $repositoryMock
            ->expects(self::once())
            ->method('add')
            ->with($expectedEntity)
        ;

        $sut = new ConfirmationEmailSender($repositoryMock, $randomNumberGeneratorMock, $dateTimeFactoryMock, $mailerMock);
        $sut->sendVerificationEmail($userMock);
    }

    public function testCanSendEmailImmediatelyWhenNoRecordFound(): void
    {
        $randomNumberGeneratorMock = $this->createMock(RandomNumberGeneratorInterface::class);
        $repositoryMock = $this->createMock(ConfirmEmailCodeRepository::class);
        $dateTimeFactoryMock = $this->createMock(DateTimeFactoryInterface::class);
        $mailerMock = $this->createMock(MailerInterface::class);
        $userMock = $this->createMock(User::class);

        $repositoryMock->method('findOneBy')->willReturn(null);

        $sut = new ConfirmationEmailSender($repositoryMock, $randomNumberGeneratorMock, $dateTimeFactoryMock, $mailerMock);
        self::assertTrue($sut->canSendNextEmail($userMock));
    }

    public function testCanSendNextEmail(): void
    {
        $randomNumberGeneratorMock = $this->createMock(RandomNumberGeneratorInterface::class);
        $repositoryMock = $this->createMock(ConfirmEmailCodeRepository::class);
        $dateTimeFactoryMock = $this->createMock(DateTimeFactoryInterface::class);
        $mailerMock = $this->createMock(MailerInterface::class);
        $userMock = $this->createMock(User::class);
        $messageMock = $this->createMock(ConfirmEmailCode::class);

        $messageMock
            ->method('getCreatedAt')
            ->willReturn(new \DateTimeImmutable('2022-01-01 12:00'))
        ;

        $repositoryMock
            ->method('findOneBy')
            ->willReturn($messageMock)
        ;

        $dateTimeFactoryMock
            ->method('now')
            ->willReturn(new \DateTimeImmutable('2022-01-01 12:16'))
        ;

        $sut = new ConfirmationEmailSender($repositoryMock, $randomNumberGeneratorMock, $dateTimeFactoryMock, $mailerMock);
        self::assertTrue($sut->canSendNextEmail($userMock));
    }

    public function testEmailCannotBeSentWhenTimeDidPassed(): void
    {
        $randomNumberGeneratorMock = $this->createMock(RandomNumberGeneratorInterface::class);
        $repositoryMock = $this->createMock(ConfirmEmailCodeRepository::class);
        $mailerMock = $this->createMock(MailerInterface::class);
        $userMock = $this->createMock(User::class);
        $messageMock = $this->createMock(ConfirmEmailCode::class);
        $dateTimeFactoryMock = $this->createMock(DateTimeFactoryInterface::class);

        $messageMock
            ->method('getCreatedAt')
            ->willReturn(new \DateTimeImmutable('2022-01-01 12:00'))
        ;

        $repositoryMock
            ->method('findOneBy')
            ->willReturn($messageMock)
        ;

        $dateTimeFactoryMock
            ->method('now')
            ->willReturn(new \DateTimeImmutable('2022-01-01 12:14'))
        ;

        $sut = new ConfirmationEmailSender($repositoryMock, $randomNumberGeneratorMock, $dateTimeFactoryMock, $mailerMock);
        self::assertFalse($sut->canSendNextEmail($userMock));
    }
}
