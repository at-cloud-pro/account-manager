<?php

declare(strict_types=1);

namespace App\Tests\functional\Gui\Account;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Tests\helper\AccountForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @covers \App\User\UI\Controller\Gui\UnmarkUserAction
 */
final class UnmarkUserActionTest extends WebTestCase
{
    use AccountForTestTrait;

    public function testHappyPath(): void
    {
        $client = self::createClient();

        $john = $this->getPreparedAdminUser();
        $john->setRoles([...$john->getRoles(), 'ROLE_ACCOUNT_FOR_REMOVAL']);
        $this->storeUser($john);
        // todo: add database repository saver helper

        $client->loginUser($john, Firewall::NAME_GUI);

        $client->request('GET', "account/unmark/{$john->getId()}");
        self::assertResponseRedirects('/dashboard/accounts');

        $john = $this->getPreparedAdminUser();
        self::assertSame(['ROLE_USER', 'ROLE_ADMIN'], $john->getRoles());
    }

    public function testBaseUserAccessShouldBePermitted(): void
    {
        $client = self::createClient();
        $alice = $this->getPreparedBaseUser();

        $client->loginUser($alice, Firewall::NAME_GUI);
        $client->request('GET', "account/unmark/{$alice->getId()}");

        self::assertResponseStatusCodeSame(403);
    }

    public function testUnauthorizedAccessShouldBePermitted(): void
    {
        $client = self::createClient();
        $client->request('GET', 'account/unmark/00000000-0000-0000-0000-000000000000');

        self::assertResponseRedirects('http://localhost/authorize');
    }
}
