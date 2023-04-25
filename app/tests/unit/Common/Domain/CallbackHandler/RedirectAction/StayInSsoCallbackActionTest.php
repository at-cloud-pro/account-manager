<?php

declare(strict_types=1);

namespace App\Tests\unit\Common\Domain\CallbackHandler\RedirectAction;

use App\Common\Domain\Service\CallbackHandler\RedirectAction\StayInSsoCallbackAction;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 *
 * @covers \App\Common\Domain\Service\CallbackHandler\RedirectAction\StayInSsoCallbackAction
 */
final class StayInSsoCallbackActionTest extends TestCase
{
    public function testIfInterfaceMethodReturnsValidSymfonyRoute(): void
    {
        $sut = new StayInSsoCallbackAction();

        self::assertSame('app.account.view_my_account', $sut->getRedirectRoute());
    }
}
