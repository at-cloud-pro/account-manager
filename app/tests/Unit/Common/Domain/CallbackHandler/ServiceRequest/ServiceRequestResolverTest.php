<?php

declare(strict_types=1);

namespace App\Tests\Unit\Common\Domain\CallbackHandler\ServiceRequest;

use App\Common\Domain\Service\CallbackHandler\ServiceRequest\ServiceRequestResolver;
use PHPUnit\Framework\TestCase;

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
        $resolved = ServiceRequestResolver::fromString('mock-service.dev');

        self::assertSame('mock-service', $resolved->serviceName);
        self::assertSame('dev', $resolved->environmentName);
    }
}
