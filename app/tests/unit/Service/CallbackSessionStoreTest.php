<?php

declare(strict_types=1);

namespace App\Tests\unit\Service;

use App\Repository\ServiceRepositoryInterface;
use App\Service\CallbackSessionStore;
use Monolog\Test\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockFileSessionStorage;

/**
 * @internal
 * @coversNothing
 */
final class CallbackSessionStoreTest extends TestCase
{
    public function testParameterInRequestExistsAndPointsToExistingService(): void
    {
        $rs = $this->mockEmptySession();

        $requestMock = $this->createMock(Request::class);
        $requestMock->method('get')
            ->with('service')
            ->willReturn('localhost')
        ;

        $repositoryMock = $this->createMock(ServiceRepositoryInterface::class);
        $repositoryMock
            ->method('checkServiceExistsByCanonicalName')
            ->with('localhost')
            ->willReturn(true)
        ;

        $sut = new CallbackSessionStore($rs, $repositoryMock);

        $sut->initWithRequestData($requestMock);
        self::assertSame('localhost', $sut->getServiceCanonicalName());

        $sut->clear();
        self::assertNull($sut->getServiceCanonicalName());
    }

    public function testParameterInRequestDoesNotExistAndSessionIsEmpty(): void
    {
        $rs = $this->mockEmptySession();

        $requestMock = $this->createMock(Request::class);
        $requestMock->method('get')
            ->with('service')
            ->willReturn(null)
        ;

        $repositoryMock = $this->createMock(ServiceRepositoryInterface::class);

        $sut = new CallbackSessionStore($rs, $repositoryMock);

        $sut->initWithRequestData($requestMock);
        self::assertNull($sut->getServiceCanonicalName());
    }

    public function testParameterInRequestDoesNotExistAndSessionHasCorrectValue(): void
    {
        $rs = $this->mockSessionWithProperKeySet();

        $requestMock = $this->createMock(Request::class);
        $requestMock->method('get')
            ->with('service')
            ->willReturn(null)
        ;

        $repositoryMock = $this->createMock(ServiceRepositoryInterface::class);

        $sut = new CallbackSessionStore($rs, $repositoryMock);

        $sut->initWithRequestData($requestMock);
        self::assertSame('localhost', $sut->getServiceCanonicalName());
    }

    public function testParameterFromRequestDoesNotOverrideSessionValue(): void
    {
        $rs = $this->mockSessionWithProperKeySet();

        $requestMock = $this->createMock(Request::class);
        $requestMock->method('get')
            ->with('service')
            ->willReturn('new-value')
        ;

        $repositoryMock = $this->createMock(ServiceRepositoryInterface::class);

        $sut = new CallbackSessionStore($rs, $repositoryMock);

        $sut->initWithRequestData($requestMock);

        self::assertSame('localhost', $sut->getServiceCanonicalName());
        self::assertNotSame('new-value', $sut->getServiceCanonicalName());
    }

    private function mockEmptySession(): RequestStack
    {
        $mockSession = new Session(new MockFileSessionStorage());
        $rs = $this->createMock(RequestStack::class);

        $rs->method('getSession')->willReturn($mockSession);

        return $rs;
    }

    private function mockSessionWithProperKeySet(): RequestStack
    {
        $mockSession = new Session(new MockFileSessionStorage());
        $mockSession->set('service_canonical_name_session_key', 'localhost');
        $rs = $this->createMock(RequestStack::class);

        $rs->method('getSession')->willReturn($mockSession);

        return $rs;
    }
}
