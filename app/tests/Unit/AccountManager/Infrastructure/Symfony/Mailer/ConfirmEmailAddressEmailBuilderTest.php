<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\Infrastructure\Symfony\Mailer;

use App\AccountManager\Domain\UserAppLanguage;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Symfony\Mailer\ConfirmEmailAddressEmailBuilder;
use App\Common\Domain\Email;
use App\Common\Domain\Service\RandomNumberGenerator\RandomNumber;
use PHPUnit\Framework\TestCase;
use Symfony\Contracts\Translation\TranslatorInterface;

final class ConfirmEmailAddressEmailBuilderTest extends TestCase
{
    public function testBuild(): void
    {
        $translatorMock = $this->createMock(TranslatorInterface::class);
        $userMock = $this->createMock(User::class);
        $randomNumber = new RandomNumber('123456');

        $translatorMock
            ->expects(self::once())
            ->method('trans')
            ->with('confirm_email.subject', [], 'emails', 'en')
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

        $sut = new ConfirmEmailAddressEmailBuilder($translatorMock);
        $email = $sut->build($userMock, $randomNumber);

        $addresses = $email->getTo();
        self::assertCount(1, $addresses);
        self::assertSame('john.doe@example.com', $addresses[0]->getAddress());
        self::assertSame('John Doe', $addresses[0]->getName());

        $context = $email->getContext();
        self::assertIsArray($context);
        self::assertArrayHasKey('name', $context);
        self::assertSame('John Doe', $context['name']);

        self::assertArrayHasKey('code', $context);
        self::assertSame('123456', $context['code']);

        self::assertSame('translated subject', $email->getSubject());
        self::assertSame('emails/confirm_email.txt.twig', $email->getTextTemplate());
        self::assertSame('emails/confirm_email.html.twig', $email->getHtmlTemplate());

        self::assertSame('en', $email->getLocale());
    }
}
