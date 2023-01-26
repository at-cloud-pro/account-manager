<?php

declare(strict_types=1);

namespace App\Tests\unit\Health\Infrastructure\Service;

use App\HealthCheck\Domain\Result\FailureResult;
use App\HealthCheck\Domain\Result\SuccessResult;
use App\HealthCheck\Infrastructure\Service\HealthCheckService;
use App\Tests\unit\Health\Infrastructure\Checker\TestChecker;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @coversNothing
 */
final class HealthCheckServiceTest extends TestCase
{
    public function testAllSuccessServiceUse(): void
    {
        $sut = new HealthCheckService(new TestChecker(true), new TestChecker(true));
        $result = $sut->getSummarizedResult();

        self::assertTrue($result->isAppHealthy);
        self::assertEquals(new ArrayCollection([
            new SuccessResult(new TestChecker(true)),
            new SuccessResult(new TestChecker(true)),
        ]), $result->checkerResults);
    }

    public function testAtLeasOneServiceFails(): void
    {
        $sut = new HealthCheckService(new TestChecker(true), new TestChecker(false));
        $result = $sut->getSummarizedResult();

        self::assertFalse($result->isAppHealthy);
        self::assertEquals(new ArrayCollection([
            new SuccessResult(new TestChecker(true)),
            new FailureResult(new TestChecker(false)),
        ]), $result->checkerResults);
    }
}
