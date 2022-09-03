<?php

declare(strict_types=1);

namespace App\Tests\functional\Gui\Dashboard\Account;

use App\Security\Firewall;
use App\Tests\helper\AccountForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 * @covers \App\Controller\Gui\Dashboard\Account\ShowMyAccountAction
 */
final class ShowMyAccountActionTest extends WebTestCase
{
    use AccountForTestTrait;

    public function testAccessWithCorrectAuth(): void
    {
        $client = self::createClient();

        $client->loginUser($this->getApplicationAdminUser(), Firewall::NAME_GUI);

        $client->request('GET', '/dashboard');
        self::assertResponseIsSuccessful();
    }

    public function testAccessAsNormalUser(): void
    {
        $client = self::createClient();

        $client->loginUser($this->getApplicationBaseUser(), Firewall::NAME_GUI);

        $client->request('GET', '/dashboard');
        self::assertResponseIsSuccessful();
    }

    public function testAccessAsUnauthorized(): void
    {
        $client = self::createClient();

        $client->request('GET', '/dashboard');
        self::assertResponseRedirects('http://localhost/authorize');
    }
}
