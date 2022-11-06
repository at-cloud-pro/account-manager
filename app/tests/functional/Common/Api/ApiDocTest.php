<?php

declare(strict_types=1);

namespace App\Tests\functional\Common\Api;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @coversNothing
 */
final class ApiDocTest extends WebTestCase
{
    public function testIfDocPageIsAccessible(): void
    {
        $client = self::createClient();
        $client->request('GET', '/api/doc');

        self::assertResponseIsSuccessful();
    }
}
