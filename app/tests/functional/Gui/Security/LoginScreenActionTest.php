<?php

declare(strict_types=1);

namespace App\Tests\functional\Gui\Security;

use App\Tests\helper\AccountForTestTrait;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * @internal
 *
 * @covers \App\Common\UI\Controller\Gui\Security\LoginScreenAction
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

        $submitButtonNode = $crawler->selectButton('login_form[save]');
        $form = $submitButtonNode->form();

        self::assertSame('POST', $form->getMethod());

        $data = [
            'login_form[email]' => 'john.doe@example.com',
            'login_form[password]' => 'awesomejoe',
            'login_form[shouldUserBeRemembered]' => 1,
        ];

        $client->submit($form, $data);
        self::assertResponseRedirects('/redirect_to_external_service');
    }

    public function testOnceMistakenICanFillFormOnceAgain(): void
    {
        $client = self::createClient();
        $client->followRedirects();

        $crawler = $client->request('GET', '/authorize', ['service' => 'mock_service_1']);

        $submitButtonNode = $crawler->selectButton('login_form[save]');
        $form = $submitButtonNode->form();

        $incorrectFormData = [
            'login_form[email]' => 'john.doe@example.com',
            'login_form[password]' => 'definitely-not-right-password',
            'login_form[shouldUserBeRemembered]' => 1,
        ];

        $crawler = $client->submit($form, $incorrectFormData);

        self::assertResponseIsSuccessful();
        self::assertSame('http://localhost/authorize', $client->getRequest()->getUri());

        $submitButtonNode = $crawler->selectButton('login_form[save]');
        $form = $submitButtonNode->form();

        $correctFormData = [
            'login_form[email]' => 'john.doe@example.com',
            'login_form[password]' => 'awesomejoe',
            'login_form[shouldUserBeRemembered]' => 1,
        ];
        $client->followRedirects(false);
        $client->submit($form, $correctFormData);

        self::assertResponseRedirects('/redirect_to_external_service');
    }

    public function testLoggingInToSsoRedirectsToSsoVerifyPasswordPage(): void
    {
        $client = self::createClient();
        $crawler = $client->request('GET', '/authorize', ['service' => 'sso']);

        $submitButtonNode = $crawler->selectButton('login_form[save]');
        $form = $submitButtonNode->form();

        self::assertSame('POST', $form->getMethod());

        $data = [
            // john has not verified his email (fixtures)
            'login_form[email]' => 'john.doe@example.com',
            'login_form[password]' => 'awesomejoe',
            'login_form[shouldUserBeRemembered]' => 1,
        ];

        $client->submit($form, $data);
        self::assertResponseRedirects('/dashboard/accounts/verify_email', 302);
    }

    public function testLoggingInToSsoRedirectsToSsoDashboardOnceUserHasVerifiedTheirEmail(): void
    {
        $client = self::createClient();
        $crawler = $client->request('GET', '/authorize', ['service' => 'sso']);

        $submitButtonNode = $crawler->selectButton('login_form[save]');
        $form = $submitButtonNode->form();

        self::assertSame('POST', $form->getMethod());

        $data = [
            // alice has verified her email (fixtures)
            'login_form[email]' => 'alice.doe@example.com',
            'login_form[password]' => 'awesomealice',
            'login_form[shouldUserBeRemembered]' => 1,
        ];

        $client->submit($form, $data);
        self::assertResponseRedirects('/dashboard', 302);
    }
}
