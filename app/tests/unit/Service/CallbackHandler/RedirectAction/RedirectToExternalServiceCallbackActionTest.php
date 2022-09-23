<?php

declare(strict_types=1);

namespace App\Tests\unit\Service\CallbackHandler\RedirectAction;

use App\Entity\ExternalServiceEnvironment;
use App\Service\CallbackHandler\RedirectAction\RedirectToExternalServiceCallbackAction;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \App\Service\CallbackHandler\RedirectAction\RedirectToExternalServiceCallbackAction
 */
final class RedirectToExternalServiceCallbackActionTest extends TestCase
{
    public function testUrlIsGeneratedCorrectlyFromMockData(): void
    {
        $environmentMock = new ExternalServiceEnvironment('https://mock-service.com', '/redirect', 'dev');

        $sut = new RedirectToExternalServiceCallbackAction($environmentMock);

        self::assertSame('https://mock-service.com/redirect', $sut->getRedirectRoute());
    }
}
