<?php

declare(strict_types=1);

namespace App\Tests\functional\Gui\Dashboard\Service\Environment;

use App\Common\Infrastructure\Doctrine\Entity\ExternalServiceEnvironment;
use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Tests\helper\AccountForTestTrait;
use App\Tests\helper\ExternalServiceEnvironmentForTestTrait;
use App\Tests\helper\ExternalServiceForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\Common\UI\Controller\Gui\Dashboard\Service\Environment\RemoveEnvironmentAction
 */
final class RemoveEnvironmentActionTest extends WebTestCase
{
    use AccountForTestTrait;
    use ExternalServiceForTestTrait;
    use ExternalServiceEnvironmentForTestTrait;

    public function testRemoveWithCorrectAuth(): void
    {
        $client = self::createClient();

        $service = $this->getPreparedService();
        $env = $this->getPreparedExternalServiceEnvironment();

        $client->loginUser($this->getPreparedAdminUser(), Firewall::NAME_GUI);
        $client->request('GET', "/dashboard/services/{$service->getId()->toRfc4122()}/remove_environment/{$env->getId()->toRfc4122()}");

        self::assertNull($this->getExternalServiceEnvironmentById($env->getId()));

        // fixtures has 2 env, so we expect 1 after removal
        $service = $this->getPreparedService();
        self::assertCount(1, $service->getEnvironments());

        self::assertResponseRedirects("/dashboard/services/{$service->getId()->toRfc4122()}", 302);
    }

    public function testAccessAsNormalUser(): void
    {
        $client = self::createClient();

        $service = $this->getPreparedService();
        $env = $this->getPreparedExternalServiceEnvironment();

        $client->loginUser($this->getPreparedBaseUser(), Firewall::NAME_GUI);
        $client->request('GET', "/dashboard/services/{$service->getId()->toRfc4122()}/remove_environment/{$env->getId()->toRfc4122()}");

        self::assertInstanceOf(ExternalServiceEnvironment::class, $this->getExternalServiceEnvironmentById($env->getId()));
        self::assertResponseStatusCodeSame(403);
    }

    public function testAccessAsUnauthorized(): void
    {
        $client = self::createClient();

        $service = $this->getPreparedService();
        $env = $this->getPreparedExternalServiceEnvironment();

        $uri = "/dashboard/services/{$service->getId()->toRfc4122()}/remove_environment/{$env->getId()->toRfc4122()}";
        $client->request('GET', $uri);

        self::assertInstanceOf(ExternalServiceEnvironment::class, $this->getExternalServiceEnvironmentById($env->getId()));
        self::assertResponseRedirects('http://localhost/authorize', 302);
    }

    public function testNotExistingUuidRedirectsCorrectly(): void
    {
        $client = self::createClient();

        $notExistingUuid = Uuid::v4();

        $client->loginUser($this->getPreparedAdminUser(), Firewall::NAME_GUI);
        $uri = "/dashboard/services/{$notExistingUuid->toRfc4122()}/remove_environment/{$notExistingUuid->toRfc4122()}";
        $client->request('GET', $uri);

        self::assertResponseRedirects('/dashboard/services', 302);
    }
}
