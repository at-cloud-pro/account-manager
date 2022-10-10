<?php

declare(strict_types=1);

namespace App\Tests\functional\Api\Security;

use App\Tests\helper\AccountForTestTrait;
use App\Tests\helper\ExternalServiceForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @covers \App\User\UI\Controller\Api\CheckJwtTokenAction
 *
 * @internal
 */
final class CheckJwtTokenActionTest extends WebTestCase
{
    use AccountForTestTrait;
    use ExternalServiceForTestTrait;

    public function testCheckingJwtTokenAsNonLoggedUser(): void
    {
        $client = static::createClient();
        $client->request('GET', 'api/security/check-token');

        self::assertResponseStatusCodeSame(401);

        $response = $client->getResponse();
        $json = $response->getContent();

        self::assertIsString($json);
        $content = json_decode($json, true);

        self::assertSame('JWT Token not found', $content['message']);
    }

    public function testCheckingJwtTokenAsLoggedInUser(): void
    {
        $client = self::createClient();
        $client->loginUser($this->getPreparedBaseUser(), \App\Common\Infrastructure\Symfony\Security\Firewall::NAME_API);

        $client->request('GET', 'api/security/check-token');

        self::assertResponseStatusCodeSame(403);
    }

    public function testCheckingJwtTokenAsLoggedInUserWithCorrectToken(): void
    {
        $client = self::createClient();
        $service = $this->getPreparedService();
        $client->loginUser($this->getPreparedBaseUser(), \App\Common\Infrastructure\Symfony\Security\Firewall::NAME_API);

        $client->request(
            'GET',
            'api/security/check-token',
            server: ['HTTP_X-Sso-External-Service-Id' => $service->getId()->toRfc4122()]
        );

        self::assertResponseStatusCodeSame(204);

        $response = $client->getResponse();
        self::assertSame('', $response->getContent());
    }
}
