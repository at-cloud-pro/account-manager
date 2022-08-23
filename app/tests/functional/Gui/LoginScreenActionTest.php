<?php

declare(strict_types=1);

namespace App\Tests\functional\Gui;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 * @covers \App\Controller\Gui\LoginScreenAction
 */
final class LoginScreenActionTest extends WebTestCase
{
    public function testLaunchWithoutCallbackUrlParamWillRedirectToErrorPage(): void
    {
        $client = self::createClient();

        $client->request('GET', '/authorize');
        $this->assertResponseRedirects('/error/no-callback-params');
    }

    public function testLaunchWithCorrectHostParam(): void
    {
        $client = self::createClient();

        $client->request('GET', '/authorize', ['callback_host' => 'http://localhost:8080']);
        $this->assertResponseIsSuccessful();
    }
}
