<?php

declare(strict_types=1);

namespace App\Tests\functional\Gui\Dashboard\Account;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Tests\helper\AccountForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @covers \App\Common\UI\Controller\Gui\Dashboard\Account\CreateNewAccountAction
 */
final class CreateNewAccountActionTest extends WebTestCase
{
    use AccountForTestTrait;

    public function testAccessWithCorrectAuth(): void
    {
        $client = self::createClient();

        $client->loginUser($this->getPreparedAdminUser(), Firewall::NAME_GUI);

        $client->request('GET', '/dashboard/accounts/create');
        self::assertResponseIsSuccessful();
    }

    public function testAccessAsNormalUser(): void
    {
        $client = self::createClient();

        $client->loginUser($this->getPreparedBaseUser(), Firewall::NAME_GUI);

        $client->request('GET', '/dashboard/accounts/create');
        self::assertResponseStatusCodeSame(403);
    }

    public function testAccessAsUnauthorized(): void
    {
        $client = self::createClient();

        $client->request('GET', '/dashboard/accounts/create');
        self::assertResponseRedirects('http://localhost/authorize');
    }
}
