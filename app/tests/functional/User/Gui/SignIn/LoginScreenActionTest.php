<?php

declare(strict_types=1);

namespace App\Tests\functional\User\Gui\SignIn;

use App\Tests\helper\AccountForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @covers \App\User\UI\Controller\Gui\SignIn\SignInAction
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

        $submitButtonNode = $crawler->selectButton('sign_in_form[save]');
        $form = $submitButtonNode->form();

        self::assertSame('POST', $form->getMethod());

        $data = [
            'sign_in_form[email]' => 'john.doe@example.com',
            'sign_in_form[password]' => 'awesomejoe',
            'sign_in_form[shouldUserBeRemembered]' => 1,
        ];

        $client->submit($form, $data);
        self::assertResponseRedirects('/redirect_to_external_service');
    }

    public function testOnceMistakenICanFillFormOnceAgain(): void
    {
        $client = self::createClient();
        $client->followRedirects();

        $crawler = $client->request('GET', '/authorize', ['service' => 'mock_service_1']);

        $submitButtonNode = $crawler->selectButton('sign_in_form[save]');
        $form = $submitButtonNode->form();

        $incorrectFormData = [
            'sign_in_form[email]' => 'john.doe@example.com',
            'sign_in_form[password]' => 'definitely-not-right-password',
            'sign_in_form[shouldUserBeRemembered]' => 1,
        ];

        $crawler = $client->submit($form, $incorrectFormData);

        self::assertResponseIsSuccessful();
        self::assertSame('http://localhost/authorize', $client->getRequest()->getUri());

        $submitButtonNode = $crawler->selectButton('sign_in_form[save]');
        $form = $submitButtonNode->form();

        $correctFormData = [
            'sign_in_form[email]' => 'john.doe@example.com',
            'sign_in_form[password]' => 'awesomejoe',
            'sign_in_form[shouldUserBeRemembered]' => 1,
        ];
        $client->followRedirects(false);
        $client->submit($form, $correctFormData);

        self::assertResponseRedirects('/redirect_to_external_service');
    }

    public function testLoggingInToSsoRedirectsToSsoVerifyPasswordPage(): void
    {
        $client = self::createClient();
        $crawler = $client->request('GET', '/authorize', ['service' => 'sso']);

        $submitButtonNode = $crawler->selectButton('sign_in_form[save]');
        $form = $submitButtonNode->form();

        self::assertSame('POST', $form->getMethod());

        $data = [
            // john has not verified his email (fixtures)
            'sign_in_form[email]' => 'john.doe@example.com',
            'sign_in_form[password]' => 'awesomejoe',
            'sign_in_form[shouldUserBeRemembered]' => 1,
        ];

        $client->submit($form, $data);
        self::assertResponseRedirects('/dashboard/accounts/verify_email', 302);
    }

    public function testLoggingInToSsoRedirectsToSsoDashboardOnceUserHasVerifiedTheirEmail(): void
    {
        $client = self::createClient();
        $crawler = $client->request('GET', '/authorize', ['service' => 'sso']);

        $submitButtonNode = $crawler->selectButton('sign_in_form[save]');
        $form = $submitButtonNode->form();

        self::assertSame('POST', $form->getMethod());

        $data = [
            // alice has verified her email (fixtures)
            'sign_in_form[email]' => 'alice.doe@example.com',
            'sign_in_form[password]' => 'awesomealice',
            'sign_in_form[shouldUserBeRemembered]' => 1,
        ];

        $client->submit($form, $data);
        self::assertResponseRedirects('/dashboard', 302);
    }
}
