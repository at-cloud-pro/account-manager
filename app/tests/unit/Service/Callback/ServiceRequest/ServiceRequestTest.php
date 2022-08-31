<?php

declare(strict_types=1);

namespace App\Tests\unit\Service\Callback\ServiceRequest;

use App\Service\Callback\ServiceRequest\ServiceRequest;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class ServiceRequestTest extends TestCase
{
    public function testSimpleCreator(): void
    {
        $sut = new ServiceRequest('mock-service', 'dev');

        self::assertSame('mock-service', $sut->serviceName);
        self::assertSame('dev', $sut->environmentName);
    }
}
