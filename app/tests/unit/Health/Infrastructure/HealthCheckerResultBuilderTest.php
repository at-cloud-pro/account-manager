<?php

declare(strict_types=1);

namespace App\Tests\unit\Health\Infrastructure;

use App\HealthCheck\Domain\Result\FailureResult;
use App\HealthCheck\Domain\Result\SuccessResult;
use App\HealthCheck\Infrastructure\HealthCheckResultBuilder;
use App\Tests\unit\Health\Infrastructure\Checker\TestChecker;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @coversNothing
 */
final class HealthCheckerResultBuilderTest extends TestCase
{
    public function testOnlySuccessResultBuild(): void
    {
        $sut = new HealthCheckResultBuilder();

        $sut->applyCheckResult(new SuccessResult(new TestChecker(true)));
        $sut->applyCheckResult(new SuccessResult(new TestChecker(true)));
        $sut->applyCheckResult(new SuccessResult(new TestChecker(true)));

        $result = $sut->buildSummarizedResult();
        self::assertTrue($result->isAppHealthy);
        self::assertCount(3, $result->checkerResults);

        self::assertEquals(new ArrayCollection([
            new SuccessResult(new TestChecker(true)),
            new SuccessResult(new TestChecker(true)),
            new SuccessResult(new TestChecker(true)),
        ]), $result->checkerResults);
    }

    public function testMixedResultBuild(): void
    {
        $sut = new HealthCheckResultBuilder();

        $sut->applyCheckResult(new SuccessResult(new TestChecker(true)));
        $sut->applyCheckResult(new SuccessResult(new TestChecker(true)));
        $sut->applyCheckResult(new FailureResult(new TestChecker(false)));

        $result = $sut->buildSummarizedResult();
        self::assertFalse($result->isAppHealthy);
        self::assertCount(3, $result->checkerResults);

        self::assertEquals(new ArrayCollection([
            new SuccessResult(new TestChecker(true)),
            new SuccessResult(new TestChecker(true)),
            new FailureResult(new TestChecker(false)),
        ]), $result->checkerResults);
    }

    public function testMixedResultWithOverlappingBuild(): void
    {
        $sut = new HealthCheckResultBuilder();

        $sut->applyCheckResult(new SuccessResult(new TestChecker(true)));
        $sut->applyCheckResult(new FailureResult(new TestChecker(false)));
        $sut->applyCheckResult(new SuccessResult(new TestChecker(true)));

        $result = $sut->buildSummarizedResult();
        self::assertFalse($result->isAppHealthy);
        self::assertCount(3, $result->checkerResults);

        self::assertEquals(new ArrayCollection([
            new SuccessResult(new TestChecker(true)),
            new FailureResult(new TestChecker(false)),
            new SuccessResult(new TestChecker(true)),
        ]), $result->checkerResults);
    }

    public function testFailureResultBuild(): void
    {
        $sut = new HealthCheckResultBuilder();

        $sut->applyCheckResult(new FailureResult(new TestChecker(false)));
        $sut->applyCheckResult(new FailureResult(new TestChecker(false)));
        $sut->applyCheckResult(new FailureResult(new TestChecker(false)));

        $result = $sut->buildSummarizedResult();
        self::assertFalse($result->isAppHealthy);
        self::assertCount(3, $result->checkerResults);

        self::assertEquals(new ArrayCollection([
            new FailureResult(new TestChecker(false)),
            new FailureResult(new TestChecker(false)),
            new FailureResult(new TestChecker(false)),
        ]), $result->checkerResults);
    }
}
