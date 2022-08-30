<?php

declare(strict_types=1);

namespace App\Tests\unit\Service\Callback\RedirectAction;

use App\Service\Callback\RedirectAction\StayInSsoCallbackAction;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class StayInSsoCallbackActionTest extends TestCase
{
    public function testIfInterfaceMethodReturnsValidSymfonyRoute(): void
    {
        $sut = new StayInSsoCallbackAction();

        self::assertSame('app_admin_account-list', $sut->getRedirectRoute());
    }
}
