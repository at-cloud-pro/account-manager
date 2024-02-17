<?php

declare(strict_types=1);

namespace App\Tests\Health\Domain\Result;

use App\HealthCheck\Domain\Result\SuccessResult;
use App\Tests\Health\Infrastructure\Checker\TestChecker;
use PHPUnit\Framework\TestCase;

final class SuccessResultTest extends TestCase
{
    public function testIsHealthy(): void
    {
        $checker = new TestChecker(true);
        $sut = new SuccessResult($checker);

        self::assertEquals('TestChecker', $sut->checkerClassName);
        self::assertEquals(true, $sut->isServiceHealthy);
    }
}
