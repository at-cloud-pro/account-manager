<?php

declare(strict_types=1);

namespace App\Tests\Health\Infrastructure\Checker;

use App\HealthCheck\Domain\Result\FailureResult;
use App\HealthCheck\Domain\Result\SuccessResult;
use App\HealthCheck\Infrastructure\Checker\DbalChecker;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Result;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;

final class DbalCheckerTest extends TestCase
{
    public function testCorrectStatusOnServiceLive(): void
    {
        $connectionMock = $this->createMock(Connection::class);
        $connectionMock
            ->method('executeQuery')
            ->with('SELECT DATABASE()')
            ->willReturn($this->createMock(Result::class))
        ;

        $entityManagerMock = $this->createMock(EntityManagerInterface::class);
        $entityManagerMock
            ->expects(self::once())
            ->method('getConnection')
            ->willReturn($connectionMock)
        ;

        $sut = new DbalChecker($entityManagerMock);
        $response = $sut->getCheckResult();

        self::assertEquals(new SuccessResult($sut), $response);
    }

    public function testCorrectStatusOnServiceDown(): void
    {
        $connectionMock = $this->createMock(Connection::class);
        $connectionMock
            ->method('executeQuery')
            ->with('SELECT DATABASE()')
            ->willThrowException(new \Exception())
        ;

        $entityManagerMock = $this->createMock(EntityManagerInterface::class);
        $entityManagerMock
            ->expects(self::once())
            ->method('getConnection')
            ->willReturn($connectionMock)
        ;

        $sut = new DbalChecker($entityManagerMock);
        $response = $sut->getCheckResult();

        self::assertEquals(new FailureResult($sut), $response);
    }
}
