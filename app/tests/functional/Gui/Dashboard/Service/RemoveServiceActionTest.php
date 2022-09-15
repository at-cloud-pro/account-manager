<?php

declare(strict_types=1);

namespace App\Tests\functional\Gui\Dashboard\Service;

use App\Entity\ExternalService;
use App\Security\Firewall;
use App\Tests\helper\AccountForTestTrait;
use App\Tests\helper\ServiceForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 * @covers \App\Controller\Gui\Dashboard\Service\RemoveServiceAction
 */
final class RemoveServiceActionTest extends WebTestCase
{
    use AccountForTestTrait;
    use ServiceForTestTrait;

    public function testRemoveWithCorrectAuth(): void
    {
        $client = self::createClient();

        $service = $this->getServiceWithPreparedEnvironments();

        $client->loginUser($this->getApplicationAdminUser(), Firewall::NAME_GUI);
        $client->request('GET', "/dashboard/services/{$service->getId()->toRfc4122()}/remove");

        self::assertResponseRedirects('/dashboard/services', 302);
        self::assertNull($this->getServiceByCanonicalName('mock_service_1'));
    }

    public function testAccessAsNormalUser(): void
    {
        $client = self::createClient();

        $service = $this->getServiceWithPreparedEnvironments();

        $client->loginUser($this->getApplicationBaseUser(), Firewall::NAME_GUI);
        $client->request('GET', "/dashboard/services/{$service->getId()->toRfc4122()}/remove");

        self::assertInstanceOf(ExternalService::class, $this->getServiceByCanonicalName('mock_service_1'));
        self::assertResponseStatusCodeSame(403);
    }

    public function testAccessAsUnauthorized(): void
    {
        $client = self::createClient();

        $service = $this->getServiceWithPreparedEnvironments();

        $client->request('GET', "/dashboard/services/{$service->getId()->toRfc4122()}/remove");

        self::assertInstanceOf(ExternalService::class, $this->getServiceByCanonicalName('mock_service_1'));
        self::assertResponseRedirects('http://localhost/authorize', 302);
    }

    public function testNotExistingUuidRedirectsCorrectly(): void
    {
        $client = self::createClient();

        $notExistingUuid = Uuid::v4();

        $client->loginUser($this->getApplicationAdminUser(), Firewall::NAME_GUI);
        $client->request('GET', "/dashboard/services/{$notExistingUuid->toRfc4122()}/remove");

        self::assertResponseRedirects('/dashboard/services', 302);
    }
}
