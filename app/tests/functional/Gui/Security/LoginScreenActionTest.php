<?php

declare(strict_types=1);

namespace App\Tests\functional\Gui\Security;

use App\Tests\helper\AccountForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @covers \App\Controller\Gui\Security\LoginScreenAction
 */
final class LoginScreenActionTest extends WebTestCase
{
    use AccountForTestTrait;

    public function testEntryWithoutCallbackUrl(): void
    {
        $client = self::createClient();

        $client->request('GET', '/authorize');
        self::assertResponseRedirects('/error/no-callback-params', 302);
    }

    public function testAttemptToLogInWithCorrectData(): void
    {
        $client = self::createClient();

        $crawler = $client->request('GET', '/authorize', ['service' => 'mock_service_1']);

        $submitButtonNode = $crawler->selectButton('_submit');
        $form = $submitButtonNode->form();

        self::assertSame('POST', $form->getMethod());

        $data = [
            '_username' => 'john.doe@example.com',
            '_password' => 'awesomejoe',
            '_remember_me' => true,
        ];

        $client->submit($form, $data);
        self::assertResponseRedirects('/redirect_to_external_service');
    }

    public function testOnceMistakenICanFillFormOnceAgain(): void
    {
        $client = self::createClient();
        $client->followRedirects();

        $crawler = $client->request('GET', '/authorize', ['service' => 'mock_service_1']);

        $submitButtonNode = $crawler->selectButton('_submit');
        $form = $submitButtonNode->form();

        $incorrectFormData = [
            '_username' => 'john.doe@example.com',
            '_password' => 'definitely-not-right-password',
            '_remember_me' => true,
        ];

        $crawler = $client->submit($form, $incorrectFormData);

        self::assertResponseIsSuccessful();
        self::assertSame('http://localhost/authorize', $client->getRequest()->getUri());

        $filtered = $crawler->filter('.text-danger');
        self::assertCount(1, $filtered);

        $submitButtonNode = $crawler->selectButton('_submit');
        $form = $submitButtonNode->form();

        $correctFormData = [
            '_username' => 'john.doe@example.com',
            '_password' => 'awesomejoe',
            '_remember_me' => true,
        ];
        $client->followRedirects(false);
        $client->submit($form, $correctFormData);

        $response = $client->getResponse();
        $location = $response->headers->get('Location');

        self::assertResponseRedirects('/redirect_to_external_service');
    }

    public function testLoggingInToSsoRedirectsToSsoVerifyPasswordPage(): void
    {
        $client = self::createClient();
        $crawler = $client->request('GET', '/authorize', ['service' => 'sso']);

        $submitButtonNode = $crawler->selectButton('_submit');
        $form = $submitButtonNode->form();

        self::assertSame('POST', $form->getMethod());

        $data = [
            // john has not verified his email (fixtures)
            '_username' => 'john.doe@example.com',
            '_password' => 'awesomejoe',
            '_remember_me' => true,
        ];

        $client->submit($form, $data);
        self::assertResponseRedirects('/dashboard/accounts/verify_email', 302);
    }

    public function testLoggingInToSsoRedirectsToSsoDashboardOnceUserHasVerifiedTheirEmail(): void
    {
        $client = self::createClient();
        $crawler = $client->request('GET', '/authorize', ['service' => 'sso']);

        $submitButtonNode = $crawler->selectButton('_submit');
        $form = $submitButtonNode->form();

        self::assertSame('POST', $form->getMethod());

        $data = [
            // alice has verified her email (fixtures)
            '_username' => 'alice.doe@example.com',
            '_password' => 'awesomealice',
            '_remember_me' => true,
        ];

        $client->submit($form, $data);
        self::assertResponseRedirects('/dashboard', 302);
    }
}
