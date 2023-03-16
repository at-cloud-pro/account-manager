<?php

declare(strict_types=1);

namespace App\Tests\unit\Health\Infrastructure\Checker;

use App\HealthCheck\Domain\Result\FailureResult;
use App\HealthCheck\Domain\Result\SuccessResult;
use App\HealthCheck\Infrastructure\Checker\DbalChecker;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;

/**
 * @covers \App\HealthCheck\Infrastructure\Checker\DbalChecker
 *
 * @internal
 */
final class DbalCheckerTest extends TestCase
{
    public function testCorrectStatusOnServiceLive(): void
    {
        $exceptionMock = $this->createMock(\Exception::class);

        $connectionMock = $this->createMock(Connection::class);
        $connectionMock
            ->method('connect')
            ->willThrowException($exceptionMock)
        ;

        $entityManagerMock = $this->createMock(EntityManagerInterface::class);
        $entityManagerMock
            ->expects(self::once())
            ->method('getConnection')
            ->willReturn($connectionMock)
        ;

        $sut = new DbalChecker($entityManagerMock);

        $this->expectException(\Exception::class);
        $response = $sut->getCheckResult();

        self::assertEquals(new SuccessResult($sut), $response);
    }

    public function testCorrectStatusOnServiceDown(): void
    {
        $exceptionMock = $this->createMock(\Exception::class);

        $connectionMock = $this->createMock(Connection::class);
        $connectionMock
            ->method('connect')
            ->willThrowException($exceptionMock)
        ;

        $entityManagerMock = $this->createMock(EntityManagerInterface::class);
        $entityManagerMock
            ->expects(self::once())
            ->method('getConnection')
            ->willReturn($connectionMock)
        ;

        $sut = new DbalChecker($entityManagerMock);

        self::expectException(\Exception::class);
        $response = $sut->getCheckResult();

        self::assertEquals(new FailureResult($sut), $response);
    }
}
