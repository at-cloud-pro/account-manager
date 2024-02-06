<?php

declare(strict_types=1);

namespace App\Tests\Unit\Health\Domain\Result;

use App\HealthCheck\Domain\Result\FailureResult;
use App\Tests\Unit\Health\Infrastructure\Checker\TestChecker;
use PHPUnit\Framework\TestCase;

final class FailureResultTest extends TestCase
{
    public function testIsHealthy(): void
    {
        $checker = new TestChecker(true);
        $sut = new FailureResult($checker);

        self::assertEquals('TestChecker', $sut->checkerClassName);
        self::assertEquals(false, $sut->isServiceHealthy);
    }
}
