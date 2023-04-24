<?php

declare(strict_types=1);

namespace App\Tests\unit\Common\Domain\CallbackHandler;

use App\Common\Domain\Service\CallbackHandler\CallbackSessionStore;
use App\Common\Domain\Service\CallbackHandler\Exception\CallbackParamsNotFoundException;
use App\ExternalService\Domain\ExternalServiceStatus;
use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalServiceEnvironment;
use Monolog\Test\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockFileSessionStorage;

/**
 * @internal
 *
 * @covers \CallbackSessionStore
 */
final class CallbackSessionStoreTest extends TestCase
{
    public function testParameterInRequestExistsAndPointsToExistingService(): void
    {
        $emptySessionMock = $this->mockEmptySession();

        $requestMock = $this->createMock(Request::class);
        $requestMock->method('get')
            ->with('service')
            ->willReturn('mock-service')
        ;

        $externalServiceMock = $this->createMock(ExternalService::class);
        $externalServiceMock
            ->method('getStatus')
            ->willReturn(ExternalServiceStatus::active())
        ;

        $environmentMock = $this->createMock(ExternalServiceEnvironment::class);
        $environmentMock
            ->method('getExternalService')
            ->willReturn($externalServiceMock)
        ;

        $repositoryMock = $this->createMock(ExternalServiceStoreInterface::class);
        $repositoryMock
            ->method('findOneByCanonicalNameAndEnvironmentName')
            ->with('mock-service')
            ->willReturn($environmentMock)
        ;

        $sut = new CallbackSessionStore($emptySessionMock, $repositoryMock);
        $sut->initWithRequestData($requestMock);

        self::assertFalse($emptySessionMock->getSession()->get('app.callback.is_sso_login'));
        self::assertSame('mock-service', $emptySessionMock->getSession()->get('app.callback.name'));
        self::assertSame('prod', $emptySessionMock->getSession()->get('app.callback.environment'));
    }

    public function testParameterInRequestDoesNotExistAndSessionIsEmpty(): void
    {
        $this->expectException(CallbackParamsNotFoundException::class);

        $emptySessionMock = $this->mockEmptySession();
        $requestMock = $this->createMock(Request::class);
        $requestMock
            ->method('get')
            ->with('service')
            ->willReturn(null)
        ;

        $repositoryMock = $this->createMock(ExternalServiceStoreInterface::class);

        $sut = new CallbackSessionStore($emptySessionMock, $repositoryMock);
        $sut->initWithRequestData($requestMock);
    }

    public function testParameterInRequestDoesNotExistAndSessionHasCorrectValue(): void
    {
        $configuredSessionMock = $this->mockSessionWithProperKeySet();

        $requestMock = $this->createMock(Request::class);
        $requestMock
            ->method('get')
            ->with('service')
            ->willReturn(null)
        ;

        $repositoryMock = $this->createMock(ExternalServiceStoreInterface::class);

        $sut = new CallbackSessionStore($configuredSessionMock, $repositoryMock);
        $sut->initWithRequestData($requestMock);

        self::assertFalse($configuredSessionMock->getSession()->get('app.callback.is_sso_login'));
        self::assertSame('mock-service', $configuredSessionMock->getSession()->get('app.callback.name'));
        self::assertSame('prod', $configuredSessionMock->getSession()->get('app.callback.environment'));
    }

    public function testParameterFromRequestDoesOverrideSessionValue(): void
    {
        $configuredSessionMock = $this->mockSessionWithProperKeySet();

        $requestMock = $this->createMock(Request::class);
        $requestMock->method('get')
            ->with('service')
            ->willReturn('another-mock-service')
        ;

        $externalServiceMock = $this->createMock(ExternalService::class);
        $externalServiceMock
            ->method('getStatus')
            ->willReturn(ExternalServiceStatus::active())
        ;

        $environmentMock = $this->createMock(ExternalServiceEnvironment::class);
        $environmentMock
            ->method('getExternalService')
            ->willReturn($externalServiceMock)
        ;

        $repositoryMock = $this->createMock(ExternalServiceStoreInterface::class);
        $repositoryMock
            ->method('findOneByCanonicalNameAndEnvironmentName')
            ->with('another-mock-service')
            ->willReturn($environmentMock)
        ;

        $sut = new CallbackSessionStore($configuredSessionMock, $repositoryMock);

        $sut->initWithRequestData($requestMock);

        self::assertSame('another-mock-service', $configuredSessionMock->getSession()->get('app.callback.name'));
        self::assertNotSame('mock-service', $configuredSessionMock->getSession()->get('app.callback.name'));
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

        $mockSession->set('app.callback.is_sso_login', false);
        $mockSession->set('app.callback.name', 'mock-service');
        $mockSession->set('app.callback.environment', 'prod');

        $rs = $this->createMock(RequestStack::class);

        $rs->method('getSession')->willReturn($mockSession);

        return $rs;
    }
}
