<?php

declare(strict_types=1);

namespace App\Tests\functional\ExternalService\Gui;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Tests\helper\AccountForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @covers \App\ExternalService\UI\Controller\Gui\Service\ShowServiceListAction
 */
final class ShowServiceListActionTest extends WebTestCase
{
    use AccountForTestTrait;

    public function testAccessWithCorrectAuth(): void
    {
        $client = self::createClient();

        $client->loginUser($this->getPreparedAdminUser(), Firewall::NAME_GUI);

        $client->request('GET', '/dashboard/services');
        self::assertResponseIsSuccessful();
    }

    public function testAccessAsNormalUser(): void
    {
        $client = self::createClient();

        $client->loginUser($this->getPreparedBaseUser(), Firewall::NAME_GUI);

        $client->request('GET', '/dashboard/services');
        self::assertResponseStatusCodeSame(403);
    }

    public function testAccessAsUnauthorized(): void
    {
        $client = self::createClient();

        $client->request('GET', '/dashboard/services');
        self::assertResponseRedirects('http://localhost/authorize');
    }
}
