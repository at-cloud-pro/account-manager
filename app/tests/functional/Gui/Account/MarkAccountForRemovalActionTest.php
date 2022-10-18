<?php

declare(strict_types=1);

namespace App\Tests\functional\Gui\Account;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Tests\helper\AccountForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @covers \App\User\UI\Controller\Gui\MarkAccountForRemovalAction
 */
final class MarkAccountForRemovalActionTest extends WebTestCase
{
    use AccountForTestTrait;

    public function testHappyPath(): void
    {
        $client = self::createClient();

        $alice = $this->getPreparedBaseUser();
        $client->loginUser($alice, Firewall::NAME_GUI);

        $client->request('GET', '/dashboard/account/mark-for-removal');
        self::assertResponseRedirects('/dashboard');

        $alice = $this->getPreparedBaseUser();
        self::assertSame(['ROLE_USER', 'ROLE_EMAIL_VERIFIED', 'ROLE_ACCOUNT_FOR_REMOVAL'], $alice->getRoles());
    }

    public function testUnauthorizedAccessShouldBePermitted(): void
    {
        $client = self::createClient();
        $client->request('GET', '/dashboard/account/mark-for-removal');

        self::assertResponseRedirects('http://localhost/authorize');
    }
}
