<?php

declare(strict_types=1);

namespace App\Tests\functional\Gui\Security;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @coversNothing
 */
final class LoginErrorActionTest extends WebTestCase
{
    public function testNoCallbackParamsPage(): void
    {
        $client = self::createClient();

        $client->request('GET', '/error/no-callback-params');
        self::assertResponseIsSuccessful();
    }

    public function testServiceNotRecognized(): void
    {
        $client = self::createClient();

        $client->request('GET', '/error/service-not-recognized');
        self::assertResponseIsSuccessful();
    }

    public function testOtherScreenThrows404(): void
    {
        $client = self::createClient();

        $client->request('GET', '/error/some-undefined-error');
        self::assertResponseStatusCodeSame(404);
    }
}
