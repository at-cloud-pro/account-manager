<?php

declare(strict_types=1);

namespace App\Tests\Unit\Common\Domain\CallbackHandler\ServiceRequest;

use App\Common\Domain\Service\CallbackHandler\ServiceRequest\ServiceRequest;
use PHPUnit\Framework\TestCase;

final class ServiceRequestTest extends TestCase
{
    public function testSimpleCreator(): void
    {
        $sut = new ServiceRequest('mock-service', 'dev');

        self::assertSame('mock-service', $sut->serviceName);
        self::assertSame('dev', $sut->environmentName);
    }
}
