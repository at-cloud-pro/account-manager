<?php

declare(strict_types=1);

namespace App\Tests\unit\Common\Domain\CallbackHandler\ServiceRequest;

use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \App\Common\Domain\Service\CallbackHandler\ServiceRequest\ServiceRequest
 */
final class ServiceRequestTest extends TestCase
{
    public function testSimpleCreator(): void
    {
        $sut = new \App\Common\Domain\Service\CallbackHandler\ServiceRequest\ServiceRequest('mock-service', 'dev');

        self::assertSame('mock-service', $sut->serviceName);
        self::assertSame('dev', $sut->environmentName);
    }
}
