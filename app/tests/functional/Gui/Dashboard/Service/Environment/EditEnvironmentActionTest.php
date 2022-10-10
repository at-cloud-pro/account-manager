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
 * @covers \App\Common\UI\Controller\Gui\Dashboard\Service\Environment\EditEnvironmentAction
 */
final class EditEnvironmentActionTest extends WebTestCase
{
    use AccountForTestTrait;
    use ExternalServiceForTestTrait;
    use ExternalServiceEnvironmentForTestTrait;

    public function testEditionWithCorrectAuth(): void
    {
        $client = self::createClient();
        $client->loginUser($this->getPreparedAdminUser(), Firewall::NAME_GUI);

        $service = $this->getPreparedService();
        $env = $this->getPreparedExternalServiceEnvironment();

        $uri = "/dashboard/services/{$service->getId()->toRfc4122()}/environment/{$env->getId()->toRfc4122()}/edit";
        $crawler = $client->request('GET', $uri);

        $submitButtonNode = $crawler->selectButton('edit_environment[save]');
        $form = $submitButtonNode->form();

        self::assertSame('POST', $form->getMethod());

        // check if form is loaded with former values
        $formerFormData = $form->getValues();
        self::assertArrayHasKey('edit_environment[name]', $formerFormData);
        self::assertSame('dev', $formerFormData['edit_environment[name]']);
        self::assertArrayHasKey('edit_environment[host]', $formerFormData);
        self::assertSame('http://dev.mock-domain-1.com', $formerFormData['edit_environment[host]']);
        self::assertArrayHasKey('edit_environment[url]', $formerFormData);
        self::assertSame('/mock-url-1', $formerFormData['edit_environment[url]']);

        $newData = [
            'edit_environment[host]' => 'http://www.test_changed.example.com',
            'edit_environment[url]' => '/after_login_test_changed',
            'edit_environment[name]' => 'new_test_env_changed',
        ];
        $client->submit($form, $newData);

        $service = $this->getPreparedService();

        self::assertCount(2, $service->getEnvironments());

        /** @var ExternalServiceEnvironment $env */
        $env = $this->getExternalServiceEnvironmentById($env->getId());
        self::assertSame('http://www.test_changed.example.com', $env->getHost());
        self::assertSame('/after_login_test_changed', $env->getUrl());
        self::assertSame('new_test_env_changed', $env->getName());

        self::assertResponseRedirects("/dashboard/services/{$service->getId()->toRfc4122()}", 302);
    }

    public function testAccessAsNormalUser(): void
    {
        $client = self::createClient();
        $client->loginUser($this->getPreparedBaseUser(), Firewall::NAME_GUI);

        $service = $this->getPreparedService();
        $env = $this->getPreparedExternalServiceEnvironment();

        $uri = "/dashboard/services/{$service->getId()->toRfc4122()}/environment/{$env->getId()->toRfc4122()}/edit";
        $client->request('GET', $uri);

        self::assertResponseStatusCodeSame(403);
    }

    public function testAccessAsUnauthorized(): void
    {
        $client = self::createClient();

        $service = $this->getPreparedService();
        $env = $this->getPreparedExternalServiceEnvironment();

        $uri = "/dashboard/services/{$service->getId()->toRfc4122()}/environment/{$env->getId()->toRfc4122()}/edit";
        $client->request('GET', $uri);

        self::assertResponseRedirects('http://localhost/authorize', 302);
    }

    public function testNotExistingUuidRedirectsCorrectly(): void
    {
        $client = self::createClient();

        $notExistingUuid = Uuid::v4();

        $client->loginUser($this->getPreparedAdminUser(), Firewall::NAME_GUI);
        $uri = "/dashboard/services/{$notExistingUuid->toRfc4122()}/environment/{$notExistingUuid->toRfc4122()}/edit";
        $client->request('GET', $uri);

        self::assertResponseRedirects('/dashboard/services', 302);
    }
}
