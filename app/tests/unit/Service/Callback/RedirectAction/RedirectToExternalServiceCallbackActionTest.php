<?php

declare(strict_types=1);

namespace App\Tests\unit\Service\Callback\RedirectAction;

use App\Entity\ExternalServiceEnvironment;
use App\Service\Callback\EnvironmentAwareService\EnvironmentAwareServiceInterface;
use App\Service\Callback\RedirectAction\RedirectToExternalServiceCallbackAction;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @covers \App\Service\Callback\RedirectAction\RedirectToExternalServiceCallbackAction
 */
final class RedirectToExternalServiceCallbackActionTest extends TestCase
{
    public function testUrlIsGeneratedCorrectlyFromMockData(): void
    {
        $environmentMock = new ExternalServiceEnvironment('dev', 'https://mock-service.com', '/redirect');

        $serviceMock = $this->createMock(EnvironmentAwareServiceInterface::class);
        $serviceMock->method('getEnvironment')->willReturn($environmentMock);

        $sut = new RedirectToExternalServiceCallbackAction($serviceMock);

        self::assertSame('https://mock-service.com/redirect', $sut->getRedirectRoute());
    }
}
