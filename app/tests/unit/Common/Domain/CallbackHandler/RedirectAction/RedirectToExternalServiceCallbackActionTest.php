<?php

declare(strict_types=1);

namespace App\Tests\unit\Common\Domain\CallbackHandler\RedirectAction;

use App\Common\Domain\Service\CallbackHandler\RedirectAction\RedirectToExternalServiceCallbackAction;
use PHPUnit\Framework\TestCase;

final class RedirectToExternalServiceCallbackActionTest extends TestCase
{
    public function testUrlIsGeneratedCorrectlyFromMockData(): void
    {
        $host = 'https://mock-service.com';
        $url = '/redirect';

        $sut = new RedirectToExternalServiceCallbackAction($host, $url);

        self::assertSame('https://mock-service.com/redirect', $sut->getRedirectRoute());
    }
}
