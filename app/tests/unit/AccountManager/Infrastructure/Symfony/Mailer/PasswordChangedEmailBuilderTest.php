<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Infrastructure\Symfony\Mailer;

use App\AccountManager\Domain\UserAppLanguage;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Symfony\Mailer\PasswordChangedEmailBuilder;
use App\Common\Domain\Email;
use PHPUnit\Framework\TestCase;
use Symfony\Contracts\Translation\TranslatorInterface;

final class PasswordChangedEmailBuilderTest extends TestCase
{
    public function testBuild(): void
    {
        $translatorMock = $this->createMock(TranslatorInterface::class);
        $userMock = $this->createMock(User::class);
        $now = new \DateTimeImmutable();

        $translatorMock
            ->expects(self::once())
            ->method('trans')
            ->with('password_changed.subject', [], 'emails', 'en')
            ->willReturn('translated subject')
        ;

        $userMock
            ->method('getName')
            ->willReturn('John Doe')
        ;

        $userMock
            ->method('getEmail')
            ->willReturn(new Email('john.doe@example.com'))
        ;

        $userMock
            ->method('getAppLanguage')
            ->willReturn(UserAppLanguage::English)
        ;

        $sut = new PasswordChangedEmailBuilder($translatorMock);
        $email = $sut->build($userMock, $now);

        $addresses = $email->getTo();
        self::assertCount(1, $addresses);
        self::assertSame('john.doe@example.com', $addresses[0]->getAddress());
        self::assertSame('John Doe', $addresses[0]->getName());

        $context = $email->getContext();
        self::assertIsArray($context);
        self::assertArrayHasKey('name', $context);
        self::assertSame('John Doe', $context['name']);

        self::assertArrayHasKey('changedAt', $context);
        self::assertSame($now, $context['changedAt']);

        self::assertSame('translated subject', $email->getSubject());
        self::assertSame('emails/user_password_changed.txt.twig', $email->getTextTemplate());
        self::assertSame('emails/user_password_changed.html.twig', $email->getHtmlTemplate());

        self::assertSame('en', $email->getLocale());
    }
}
