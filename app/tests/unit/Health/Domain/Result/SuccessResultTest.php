<?php

declare(strict_types=1);

namespace App\Tests\unit\Health\Domain\Result;

use App\HealthCheck\Domain\Result\SuccessResult;
use App\Tests\unit\Health\Infrastructure\Checker\TestChecker;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \App\HealthCheck\Domain\Result\SuccessResult
 */
final class SuccessResultTest extends TestCase
{
    public function testIsHealthy(): void
    {
        $checker = new TestChecker(true);
        $sut = new SuccessResult($checker);

        $this->assertEquals('TestChecker', $sut->checkerClassName);
        $this->assertEquals(true, $sut->isServiceHealthy);
    }
}
