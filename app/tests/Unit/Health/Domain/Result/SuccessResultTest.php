<?php

declare(strict_types=1);

namespace App\Tests\Unit\Health\Domain\Result;

use App\HealthCheck\Domain\Result\SuccessResult;
use App\Tests\Unit\Health\Infrastructure\Checker\TestChecker;
use PHPUnit\Framework\TestCase;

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
