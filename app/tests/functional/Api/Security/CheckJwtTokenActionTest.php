<?php

declare(strict_types=1);

namespace App\Tests\functional\Api\Security;

use App\Security\Firewall;
use App\Tests\helper\AccountForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @covers \App\Controller\Api\Security\CheckJwtTokenAction
 *
 * @internal
 */
final class CheckJwtTokenActionTest extends WebTestCase
{
    use AccountForTestTrait;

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
        $client = static::createClient();
        $client->loginUser($this->getApplicationBaseUser(), Firewall::NAME_API);

        $client->request('GET', 'api/security/check-token');

        self::assertResponseStatusCodeSame(204);

        $response = $client->getResponse();
        self::assertSame('', $response->getContent());
    }
}
