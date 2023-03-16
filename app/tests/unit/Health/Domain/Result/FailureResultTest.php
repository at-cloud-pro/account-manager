<?php

declare(strict_types=1);

namespace App\Tests\unit\Health\Domain\Result;

use App\HealthCheck\Domain\Result\FailureResult;
use App\Tests\unit\Health\Infrastructure\Checker\TestChecker;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \App\HealthCheck\Domain\Result\FailureResult
 */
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
