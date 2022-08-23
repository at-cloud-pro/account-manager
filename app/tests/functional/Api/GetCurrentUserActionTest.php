<?php

declare(strict_types=1);

namespace App\Tests\functional\Api;

use App\Tests\functional\helper\HttpClientAwareTestCase;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @covers \App\Controller\Api\GetCurrentUserAction
 *
 * @internal
 */
final class GetCurrentUserActionTest extends WebTestCase
{
    public function testHelloWorldResponse(): void
    {
        $client = static::createClient();

        $client->request('GET', '/api/account/me');
        $response = $client->getResponse();

        self::assertSame(200, $response->getStatusCode());

        $json = $response->getContent();
        $content = json_decode($json, true);

        self::assertArrayHasKey('id', $content);
        self::assertSame('00000000-0000-0000-0000-000000000000', $content['id']);

        self::assertArrayHasKey('name', $content);
        self::assertSame('John Doe', $content['name']);
    }
}
