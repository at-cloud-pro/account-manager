<?php

declare(strict_types=1);

namespace App\Tests\unit\Service\CallbackHandler\ServiceRequest;

use App\Service\CallbackHandler\ServiceRequest\ServiceRequest;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \App\Service\CallbackHandler\ServiceRequest\ServiceRequest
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
