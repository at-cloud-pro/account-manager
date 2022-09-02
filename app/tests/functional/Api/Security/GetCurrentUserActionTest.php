<?php

declare(strict_types=1);

namespace App\Tests\functional\Api\Security;

use App\Security\Firewall;
use App\Tests\helper\AccountForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Uid\Uuid;

/**
 * @covers \App\Controller\Api\Security\GetCurrentUserAction
 *
 * @internal
 */
final class GetCurrentUserActionTest extends WebTestCase
{
    use AccountForTestTrait;

    public function testGettingCurrentUser(): void
    {
        $client = self::createClient();
        $client->loginUser($this->getApplicationBaseUser(), Firewall::NAME_API);

        $client->request('GET', '/api/security/me');
        $response = $client->getResponse();

        self::assertSame(200, $response->getStatusCode());

        $json = $response->getContent();
        self::assertIsString($json);

        $content = json_decode($json, true);

        self::assertArrayHasKey('id', $content);
        self::assertTrue(Uuid::isValid($content['id']));

        self::assertArrayHasKey('name', $content);
        self::assertSame('Alice Doe', $content['name']);

        self::assertArrayHasKey('email', $content);
        self::assertSame('alice.doe@example.com', $content['email']);
    }
}
