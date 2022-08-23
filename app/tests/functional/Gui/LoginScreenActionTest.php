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
        self::assertResponseRedirects('/error/no-callback-params', 302);
    }

    public function testLoggingWithCorrectData(): void
    {
        $client = self::createClient();
        $client->followRedirects();

        $crawler = $client->request('GET', '/authorize', ['callback_host' => 'http://localhost:8080']);

        $expectedUrl = 'http://localhost/authorize?callback_host=http%3A%2F%2Flocalhost%3A8080';
        self::assertSame($expectedUrl, $client->getRequest()->getUri());

        $submitButtonNode = $crawler->selectButton('_submit');
        $form = $submitButtonNode->form();

        self::assertSame('POST', $form->getMethod());

        $data = [
            '_username' => 'john.doe@example.com',
            '_password' => 'awesomejoe',
            '_remember_me' => true,
        ];

        $client->submit($form, $data);

        // at this moment this is expected behavior, we're redirected to main symfony page
        self::assertSame('http://localhost/', $client->getRequest()->getUri());
        self::assertResponseStatusCodeSame(404);
    }

    public function testOnceMistakenICanJustFillFormOnceAgainAndCallbackParameterPersists(): void
    {
    }
}
