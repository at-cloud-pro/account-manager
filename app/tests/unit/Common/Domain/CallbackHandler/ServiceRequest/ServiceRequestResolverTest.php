<?php

declare(strict_types=1);

namespace App\Tests\unit\Common\Domain\CallbackHandler\ServiceRequest;

use App\Common\Domain\Service\CallbackHandler\ServiceRequest\ServiceRequestResolver;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \App\Common\Domain\Service\CallbackHandler\ServiceRequest\ServiceRequestResolver
 */
final class ServiceRequestResolverTest extends TestCase
{
    public function testServiceNameWithoutDot(): void
    {
        $resolved = ServiceRequestResolver::fromString('mock-service');

        self::assertSame('mock-service', $resolved->serviceName);
        self::assertSame('prod', $resolved->environmentName);
    }

    public function testServiceNameWithDot(): void
    {
        $resolved = \App\Common\Domain\Service\CallbackHandler\ServiceRequest\ServiceRequestResolver::fromString('mock-service.dev');

        self::assertSame('mock-service', $resolved->serviceName);
        self::assertSame('dev', $resolved->environmentName);
    }
}
