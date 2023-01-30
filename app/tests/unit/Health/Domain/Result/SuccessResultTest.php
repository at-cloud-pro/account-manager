<?php

declare(strict_types=1);

namespace App\Tests\unit\Health\Domain\Result;

use App\HealthCheck\Domain\Result\SuccessResult;
use App\Tests\unit\Health\Infrastructure\Checker\TestChecker;
use PHPUnit\Framework\TestCase;

use function PHPUnit\Framework\assertEquals;

/**
 * @internal
 *
 * @coversNothing
 */
final class SuccessResultTest extends TestCase
{
    public function testIsHealthy(): void
    {
        $checker = new TestChecker(true);
        $sut = new SuccessResult($checker);

        assertEquals('TestChecker', $sut->checkerClassName);
        assertEquals(true, $sut->isServiceHealthy);
    }
}
