<?php

declare(strict_types=1);

namespace App\Tests\functional\User\Gui\SignIn;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @covers \App\User\UI\Controller\Gui\SignIn\SignInErrorAction
 */
final class SignInErrorActionTest extends WebTestCase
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

    public function testServiceIsDisabled(): void
    {
        $client = self::createClient();

        $client->request('GET', '/error/external-service-disabled');
        self::assertResponseIsSuccessful();
    }

    public function testOtherScreenThrows404(): void
    {
        $client = self::createClient();

        $client->request('GET', '/error/some-undefined-error');
        self::assertResponseStatusCodeSame(404);
    }
}
