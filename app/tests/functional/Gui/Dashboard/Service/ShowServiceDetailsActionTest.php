<?php

declare(strict_types=1);

namespace App\Tests\functional\Gui\Dashboard\Service;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Tests\helper\AccountForTestTrait;
use App\Tests\helper\ExternalServiceForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\Common\UI\Controller\Gui\Dashboard\Service\ShowServiceDetailsAction
 */
final class ShowServiceDetailsActionTest extends WebTestCase
{
    use AccountForTestTrait;
    use ExternalServiceForTestTrait;

    public function testAccessWithCorrectAuth(): void
    {
        $client = self::createClient();

        $service = $this->getPreparedService();

        $client->loginUser($this->getPreparedAdminUser(), Firewall::NAME_GUI);
        $uri = "/dashboard/services/{$service->getId()->toRfc4122()}";
        $client->request('GET', $uri);

        self::assertResponseIsSuccessful();
    }

    public function testAccessAsNormalUser(): void
    {
        $client = self::createClient();

        $service = $this->getPreparedService();

        $client->loginUser($this->getPreparedBaseUser(), Firewall::NAME_GUI);
        $uri = "/dashboard/services/{$service->getId()->toRfc4122()}";
        $client->request('GET', $uri);

        self::assertResponseStatusCodeSame(403);
    }

    public function testAccessAsUnauthorized(): void
    {
        $client = self::createClient();

        $service = $this->getPreparedService();

        $uri = "/dashboard/services/{$service->getId()->toRfc4122()}";
        $client->request('GET', $uri);
        self::assertResponseRedirects('http://localhost/authorize', 302);
    }

    public function testNotExistingUuidRedirectsCorrectly(): void
    {
        $client = self::createClient();

        $notExistingUuid = Uuid::v4();

        $client->loginUser($this->getPreparedAdminUser(), Firewall::NAME_GUI);
        $uri = "/dashboard/services/{$notExistingUuid->toRfc4122()}";
        $client->request('GET', $uri);

        self::assertResponseRedirects('/dashboard/services', 302);
    }
}
