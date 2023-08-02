<?php

declare(strict_types=1);

namespace App\Tests\unit\AccountManager\UI\Cookie;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\UI\Cookie\RememberedUserStore\RememberedUserCookieFlyweight;
use App\AccountManager\UI\Cookie\RememberedUserStore\RememberedUserCookiesStore;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\InputBag;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Serializer\SerializerInterface;

/**
 * @interal
 *
 * @covers \App\AccountManager\UI\Cookie\RememberedUserStore\RememberedUserCookiesStore
 *
 * @internal
 */
final class RememberedUserCookiesStoreTest extends TestCase
{
    public function testGetRememberedUsersFromRequestOnceCookieIsSet(): void
    {
        $serializerMock = $this->createMock(SerializerInterface::class);
        $serializerMock
            ->expects(self::once())
            ->method('deserialize')
            ->with(
                '[{"name":"John Doe","email":"john.doe@example.com"}]',
                'App\AccountManager\UI\Cookie\RememberedUserStore\RememberedUserCookieFlyweight[]',
                'json'
            )->willReturn([] /* it does not matter */)
        ;

        $requestMock = $this->createMock(Request::class);
        $requestMock->cookies = new InputBag(['remembered_users' => '[{"name":"John Doe","email":"john.doe@example.com"}]']);

        $sut = new RememberedUserCookiesStore($serializerMock);
        $sut->getRememberedUsersFromRequest($requestMock);
    }

    public function testGetRememberedUsersFromRequestWithNoCookie(): void
    {
        $serializerMock = $this->createMock(SerializerInterface::class);
        $serializerMock
            ->expects(self::once())
            ->method('deserialize')
            ->with(
                '[]',
                'App\AccountManager\UI\Cookie\RememberedUserStore\RememberedUserCookieFlyweight[]',
                'json'
            )->willReturn([] /* it does not matter */)
        ;

        $requestMock = $this->createMock(Request::class);
        $requestMock->cookies = new InputBag();

        $sut = new RememberedUserCookiesStore($serializerMock);
        $sut->getRememberedUsersFromRequest($requestMock);
    }

    public function testBaseUserRemembering(): void
    {
        $serializerMock = $this->createMock(SerializerInterface::class);
        $serializerMock
            ->method('serialize')
            ->with(
                [new RememberedUserCookieFlyweight('John Doe', 'john.doe@example.com')],
                'json'
            )->willReturn('[{"name":"John Doe","email":"john.doe@example.com"}]')
        ;

        $serializerMock
            ->method('deserialize')
            ->willReturn([])
        ;

        $requestMock = $this->createMock(Request::class);
        $requestMock->cookies = new InputBag();

        $userMock = $this->createMock(User::class);
        $userMock
            ->method('getEmail')
            ->willReturn('john.doe@example.com')
        ;
        $userMock
            ->method('getName')
            ->willReturn('John Doe')
        ;

        $responseMock = $this->createMock(Response::class);
        $inputBag = new ResponseHeaderBag();
        $responseMock->headers = $inputBag;

        $sut = new RememberedUserCookiesStore($serializerMock);
        $sut->rememberUserInResponse($userMock, $requestMock, $responseMock);

        $cookies = $responseMock->headers->getCookies();
        self::assertIsArray($cookies);
        self::assertCount(1, $cookies);

        self::assertSame('remembered_users', $cookies[0]->getName());
        self::assertSame('[{"name":"John Doe","email":"john.doe@example.com"}]', $cookies[0]->getValue());
    }

    public function testUsersWithSameEmailAreNotDuplicated(): void
    {
        $serializerMock = $this->createMock(SerializerInterface::class);

        $serializerMock
            ->method('deserialize')
            ->willReturn([new RememberedUserCookieFlyweight('John Doe', 'john.doe@example.com')])
        ;

        $requestMock = $this->createMock(Request::class);
        $requestMock->cookies = new InputBag();

        $userMock = $this->createMock(User::class);
        $userMock
            ->method('getEmail')
            ->willReturn('john.doe@example.com')
        ;
        $userMock
            ->method('getName')
            ->willReturn('John Doe')
        ;

        $responseMock = $this->createMock(Response::class);
        $inputBag = new ResponseHeaderBag();
        $responseMock->headers = $inputBag;

        $sut = new RememberedUserCookiesStore($serializerMock);
        $sut->rememberUserInResponse($userMock, $requestMock, $responseMock);

        $cookies = $responseMock->headers->getCookies();
        self::assertIsArray($cookies);

        // cookies header is not added, no new entry
        self::assertCount(0, $cookies);
    }

    public function testUserWithNewEmailWillBeAddedToRememberedAccounts(): void
    {
        $serializerMock = $this->createMock(SerializerInterface::class);
        $serializerMock
            ->method('serialize')
            ->with(
                [
                    new RememberedUserCookieFlyweight('Alice Doe', 'alice.doe@example.com'),
                    new RememberedUserCookieFlyweight('John Doe', 'john.doe@example.com'),
                ],
                'json'
            )->willReturn('[{"name":"John Doe","email":"john.doe@example.com"},{"name":"Alice Doe","email":"alice.doe@example.com"}]')
        ;

        $serializerMock
            ->method('deserialize')
            ->willReturn([new RememberedUserCookieFlyweight('Alice Doe', 'alice.doe@example.com')])
        ;

        $requestMock = $this->createMock(Request::class);
        $requestMock->cookies = new InputBag();

        $userMock = $this->createMock(User::class);
        $userMock
            ->method('getEmail')
            ->willReturn('john.doe@example.com')
        ;
        $userMock
            ->method('getName')
            ->willReturn('John Doe')
        ;

        $responseMock = $this->createMock(Response::class);
        $inputBag = new ResponseHeaderBag();
        $responseMock->headers = $inputBag;

        $sut = new RememberedUserCookiesStore($serializerMock);
        $sut->rememberUserInResponse($userMock, $requestMock, $responseMock);

        $cookies = $responseMock->headers->getCookies();
        self::assertIsArray($cookies);
        self::assertCount(1, $cookies);

        self::assertSame('remembered_users', $cookies[0]->getName());
        self::assertSame('[{"name":"John Doe","email":"john.doe@example.com"},{"name":"Alice Doe","email":"alice.doe@example.com"}]', $cookies[0]->getValue());
    }
}
