<?php

declare(strict_types=1);

namespace App\Tests\functional\Gui\Dashboard\Service;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Tests\helper\AccountForTestTrait;
use App\Tests\helper\ExternalServiceForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @covers \App\Common\UI\Controller\Gui\Dashboard\Service\CreateNewServiceAction
 */
final class CreateNewServiceActionTest extends WebTestCase
{
    use AccountForTestTrait;
    use ExternalServiceForTestTrait;

    public function testCreationWithCorrectAuth(): void
    {
        $client = self::createClient();

        $client->loginUser($this->getPreparedAdminUser(), Firewall::NAME_GUI);
        $crawler = $client->request('GET', '/dashboard/services/create_new_service');

        $submitButtonNode = $crawler->selectButton('create_new_service[save]');
        $form = $submitButtonNode->form();

        self::assertSame('POST', $form->getMethod());

        $data = [
            'create_new_service[friendlyName]' => 'New Test Service',
            'create_new_service[canonicalName]' => 'new_test_service',
        ];
        $client->submit($form, $data);

        $service = $this->getServiceByCanonicalName('new_test_service');
        self::assertNotNull($service);
        self::assertSame('New Test Service', $service->getFriendlyName());
        self::assertSame('new_test_service', $service->getCanonicalName());
        self::assertEmpty($service->getEnvironments());

        self::assertResponseRedirects('/dashboard/services', 302);
    }

    public function testAccessAsNormalUser(): void
    {
        $client = self::createClient();

        $client->loginUser($this->getPreparedBaseUser(), Firewall::NAME_GUI);
        $client->request('GET', '/dashboard/services/create_new_service');

        self::assertResponseStatusCodeSame(403);
    }

    public function testAccessAsUnauthorized(): void
    {
        $client = self::createClient();

        $client->request('GET', '/dashboard/services/create_new_service');

        self::assertResponseRedirects('http://localhost/authorize', 302);
    }
}
