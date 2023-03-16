<?php

declare(strict_types=1);

namespace App\Tests\unit\Health\Infrastructure\Checker;

use App\HealthCheck\Domain\Result\FailureResult;
use App\HealthCheck\Domain\Result\SuccessResult;
use App\HealthCheck\Infrastructure\Checker\ApiDocChecker;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * @covers \App\HealthCheck\Infrastructure\Checker\ApiDocChecker
 *
 * @internal
 */
final class ApiDocCheckerTest extends TestCase
{
    public function testCorrectStatusOnServiceLive(): void
    {
        $httpClientMock = $this->createMock(HttpClientInterface::class);
        $httpClientMock
            ->expects(self::once())
            ->method('request')
            ->with('GET', 'http://localhost/api/doc')
        ;

        $sut = new ApiDocChecker($httpClientMock);
        $response = $sut->getCheckResult();

        self::assertEquals(new SuccessResult($sut), $response);
    }

    public function testCorrectStatusOnServiceDown(): void
    {
        $transportExceptionMock = $this->createMock(TransportExceptionInterface::class);

        $httpClientMock = $this->createMock(HttpClientInterface::class);
        $httpClientMock
            ->expects(self::once())
            ->method('request')
            ->with('GET', 'http://localhost/api/doc')
            ->willThrowException($transportExceptionMock)
        ;

        $sut = new ApiDocChecker($httpClientMock);

        self::expectException(TransportExceptionInterface::class);
        $response = $sut->getCheckResult();

        self::assertEquals(new FailureResult($sut), $response);
    }
}
