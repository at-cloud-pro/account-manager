<?php

declare(strict_types=1);

namespace App\Tests\functional\ExternalService\Gui;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\ExternalService\Domain\ExternalServiceStatus;
use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use App\Tests\helper\AccountForTestTrait;
use App\Tests\helper\ExternalServiceForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @covers \App\ExternalService\UI\Controller\Gui\Service\DisableServiceAction
 */
final class EnableServiceActionTest extends WebTestCase
{
    use AccountForTestTrait;
    use ExternalServiceForTestTrait;

    public function testEnablingServiceByAdminUser(): void
    {
        $client = self::createClient();

        /** @var ExternalServiceRepository $serviceRepository */
        $serviceRepository = $this->getContainer()->get(ExternalServiceRepository::class);

        // Prepare service to be disabled at test start
        $service = $this->getPreparedService();
        $service->updateStatus(ExternalServiceStatus::inactive());
        $serviceRepository->save($service, true);

        // Authorization
        $client->loginUser($this->getPreparedAdminUser(), Firewall::NAME_GUI);

        // Request
        $uri = "/dashboard/services/{$service->getId()->toRfc4122()}/enable";
        $client->request('GET', $uri);

        self::assertEquals(ExternalServiceStatus::active(), $service->getStatus());
        self::assertResponseRedirects("/dashboard/services/{$service->getId()->toRfc4122()}");
    }

    public function testEnablingServiceAsNormalUser(): void
    {
        $client = self::createClient();
        $service = $this->getPreparedService();

        $client->loginUser($this->getPreparedBaseUser(), Firewall::NAME_GUI);
        $client->request('GET', "/dashboard/services/{$service->getId()->toRfc4122()}/enable");

        self::assertResponseStatusCodeSame(403);
    }

    public function testEnablingServiceByUnauthorizedUser(): void
    {
        $client = self::createClient();
        $service = $this->getPreparedService();

        $uri = "/dashboard/services/{$service->getId()->toRfc4122()}/enable";
        $client->request('GET', $uri);

        self::assertResponseRedirects('http://localhost/authorize', 302);
    }
}
