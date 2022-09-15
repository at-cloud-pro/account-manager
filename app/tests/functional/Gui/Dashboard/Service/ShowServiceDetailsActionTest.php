<?php

declare(strict_types=1);

namespace App\Tests\functional\Gui\Dashboard\Service;

use App\Security\Firewall;
use App\Tests\helper\AccountForTestTrait;
use App\Tests\helper\ServiceForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 * @covers \App\Controller\Gui\Dashboard\Service\ShowServiceDetailsAction
 */
final class ShowServiceDetailsActionTest extends WebTestCase
{
    use AccountForTestTrait;
    use ServiceForTestTrait;

    public function testAccessWithCorrectAuth(): void
    {
        $client = self::createClient();

        $service = $this->getServiceWithPreparedEnvironments();

        $client->loginUser($this->getApplicationAdminUser(), Firewall::NAME_GUI);
        $client->request('GET', "/dashboard/services/{$service->getId()->toRfc4122()}");

        self::assertResponseIsSuccessful();
    }

    public function testAccessAsNormalUser(): void
    {
        $client = self::createClient();

        $service = $this->getServiceWithPreparedEnvironments();

        $client->loginUser($this->getApplicationBaseUser(), Firewall::NAME_GUI);
        $client->request('GET', "/dashboard/services/{$service->getId()->toRfc4122()}");

        self::assertResponseStatusCodeSame(403);
    }

    public function testAccessAsUnauthorized(): void
    {
        $client = self::createClient();

        $service = $this->getServiceWithPreparedEnvironments();

        $client->request('GET', "/dashboard/services/{$service->getId()->toRfc4122()}");
        self::assertResponseRedirects('http://localhost/authorize', 302);
    }

    public function testNotExistingUuidRedirectsCorrectly(): void
    {
        $client = self::createClient();

        $notExistingUuid = Uuid::v4();

        $client->loginUser($this->getApplicationAdminUser(), Firewall::NAME_GUI);
        $client->request('GET', "/dashboard/services/{$notExistingUuid->toRfc4122()}");

        self::assertResponseRedirects('/dashboard/services', 302);
    }
}
