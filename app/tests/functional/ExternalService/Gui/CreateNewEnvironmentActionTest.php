<?php

declare(strict_types=1);

namespace App\Tests\functional\ExternalService\Gui;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalServiceEnvironment;
use App\Tests\helper\AccountForTestTrait;
use App\Tests\helper\ExternalServiceForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @internal
 *
 * @covers \App\ExternalService\UI\Controller\Gui\Environment\CreateNewEnvironmentAction
 */
final class CreateNewEnvironmentActionTest extends WebTestCase
{
    use AccountForTestTrait;
    use ExternalServiceForTestTrait;

    public function testCreationWithCorrectAuth(): void
    {
        $client = self::createClient();
        $client->loginUser($this->getPreparedAdminUser(), Firewall::NAME_GUI);
        $service = $this->getPreparedService();

        $uri = "/dashboard/services/{$service->getId()->toRfc4122()}/create_environment";
        $crawler = $client->request('GET', $uri);

        $submitButtonNode = $crawler->selectButton('create_new_environment[save]');
        $form = $submitButtonNode->form();

        self::assertSame('POST', $form->getMethod());

        $data = [
            'create_new_environment[host]' => 'http://www.test.example.com',
            'create_new_environment[url]' => '/after_login_test',
            'create_new_environment[name]' => 'new_test_env',
        ];
        $client->submit($form, $data);

        $service = $this->getPreparedService();

        // fixtures has 2 envs, so we expect 3
        self::assertCount(3, $service->getEnvironments());

        /** @var ExternalServiceEnvironment $env */
        $env = $service->getEnvironments()->last();
        self::assertSame('http://www.test.example.com', $env->getHost());
        self::assertSame('/after_login_test', $env->getUrl());
        self::assertSame('new_test_env', $env->getName());

        self::assertResponseRedirects("/dashboard/services/{$service->getId()->toRfc4122()}", 302);
    }

    public function testAccessAsNormalUser(): void
    {
        $client = self::createClient();
        $client->loginUser($this->getPreparedBaseUser(), Firewall::NAME_GUI);
        $service = $this->getPreparedService();

        $client->request('GET', "/dashboard/services/{$service->getId()->toRfc4122()}/create_environment");

        self::assertResponseStatusCodeSame(403);
    }

    public function testAccessAsUnauthorized(): void
    {
        $client = self::createClient();
        $service = $this->getPreparedService();

        $uri = "/dashboard/services/{$service->getId()->toRfc4122()}/create_environment";
        $client->request('GET', $uri);

        self::assertResponseRedirects('http://localhost/authorize', 302);
    }

    public function testNotExistingUuidRedirectsCorrectly(): void
    {
        $client = self::createClient();

        $notExistingUuid = Uuid::v4();

        $client->loginUser($this->getPreparedAdminUser(), Firewall::NAME_GUI);
        $uri = "/dashboard/services/{$notExistingUuid->toRfc4122()}/create_environment";
        $client->request('GET', $uri);

        self::assertResponseRedirects('/dashboard/services', 302);
    }
}
