<?php

declare(strict_types=1);

namespace App\Tests\unit\Health\Domain;

use App\HealthCheck\Domain\HealthCheckResult;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \App\HealthCheck\Domain\HealthCheckResult
 */
final class HealthCheckResultTest extends TestCase
{
    public function testCorrectAssignments(): void
    {
        $collectionMock = $this->createMock(ArrayCollection::class);
        $sut = new HealthCheckResult(true, $collectionMock);

        self::assertEquals(true, $sut->isAppHealthy);
        self::assertEquals($collectionMock, $sut->checkerResults);
    }
}
