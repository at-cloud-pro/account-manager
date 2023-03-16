<?php

declare(strict_types=1);

namespace App\Tests\unit\Health\Infrastructure\Checker;

use App\HealthCheck\Domain\Result\FailureResult;
use App\HealthCheck\Domain\Result\SuccessResult;
use App\HealthCheck\Infrastructure\Checker\AppChecker;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * @internal
 *
 * @covers \App\HealthCheck\Infrastructure\Checker\AppChecker
 */
final class AppCheckerTest extends TestCase
{
    public function testCorrectStatusOnServiceLive(): void
    {
        $httpClientMock = $this->createMock(HttpClientInterface::class);
        $httpClientMock
            ->expects(self::once())
            ->method('request')
            ->with('GET', 'http://localhost')
        ;

        $sut = new AppChecker($httpClientMock);
        $response = $sut->getCheckResult();

        self::assertEquals(new SuccessResult($sut), $response);
    }

    public function checkCorrectStatusOnServiceDown(): void
    {
        $transportExceptionMock = $this->createMock(TransportExceptionInterface::class);

        $httpClientMock = $this->createMock(HttpClientInterface::class);
        $httpClientMock
            ->expects(self::once())
            ->method('request')
            ->with('GET', 'http://localhost')
            ->willThrowException($transportExceptionMock)
        ;

        $sut = new AppChecker($httpClientMock);

        self::expectException(TransportExceptionInterface::class);
        $response = $sut->getCheckResult();

        self::assertEquals(new FailureResult($sut), $response);
    }
}
