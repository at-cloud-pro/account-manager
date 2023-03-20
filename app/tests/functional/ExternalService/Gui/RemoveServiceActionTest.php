<?php

declare(strict_types=1);

namespace App\Tests\functional\ExternalService\Gui;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\Tests\helper\AccountForTestTrait;
use App\Tests\helper\ExternalServiceForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\ExternalService\UI\Controller\Gui\Service\RemoveServiceAction
 */
final class RemoveServiceActionTest extends WebTestCase
{
    use AccountForTestTrait;
    use ExternalServiceForTestTrait;

    public function testRemoveWithCorrectAuth(): void
    {
        $client = self::createClient();
        $service = $this->getPreparedService();

        $client->loginUser($this->getPreparedAdminUser(), Firewall::NAME_GUI);
        $uri = "/dashboard/services/{$service->getId()->toRfc4122()}/remove";
        $client->request('GET', $uri);

        self::assertResponseRedirects('/dashboard/services', 302);
        self::assertNull($this->getServiceByCanonicalName('mock_service_1'));
    }

    public function testAccessAsNormalUser(): void
    {
        $client = self::createClient();
        $service = $this->getPreparedService();

        $client->loginUser($this->getPreparedBaseUser(), Firewall::NAME_GUI);
        $uri = "/dashboard/services/{$service->getId()->toRfc4122()}/remove";
        $client->request('GET', $uri);

        self::assertInstanceOf(ExternalService::class, $this->getServiceByCanonicalName('mock_service_1'));
        self::assertResponseStatusCodeSame(403);
    }

    public function testAccessAsUnauthorized(): void
    {
        $client = self::createClient();
        $service = $this->getPreparedService();

        $uri = "/dashboard/services/{$service->getId()->toRfc4122()}/remove";
        $client->request('GET', $uri);

        self::assertInstanceOf(ExternalService::class, $this->getServiceByCanonicalName('mock_service_1'));
        self::assertResponseRedirects('http://localhost/authorize', 302);
    }

    public function testNotExistingUuidRedirectsCorrectly(): void
    {
        $client = self::createClient();

        $notExistingUuid = Uuid::v4();

        $client->loginUser($this->getPreparedAdminUser(), Firewall::NAME_GUI);
        $uri = "/dashboard/services/{$notExistingUuid->toRfc4122()}/remove";
        $client->request('GET', $uri);

        self::assertResponseRedirects('/dashboard/services', 302);
    }
}
