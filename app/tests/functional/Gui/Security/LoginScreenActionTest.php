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

        // 1. We expect to see form screen
        $crawler = $client->request('GET', '/authorize', ['service' => 'mock_service_1']);

        $submitButtonNode = $crawler->selectButton('_submit');
        $form = $submitButtonNode->form();

        self::assertSame('POST', $form->getMethod());

        $data = [
            '_username' => 'john.doe@example.com',
            '_password' => 'awesomejoe',
            '_remember_me' => true,
        ];

        // 2. We're filling form with correct data
        $client->submit($form, $data);

        // 3. We expect to be redirected correctly
        // since we cannot predict JWT we're checking separately the URL and the token itself
        $response = $client->getResponse();
        $location = $response->headers->get('Location');

        self::assertIsString($location);
        [$url, $jwt] = explode('?token=', $location);

        self::assertSame('https://mock-domain-1.com/mock-url-2', $url);

        $jwtRegex = '(^[A-Za-z0-9-_]*\.[A-Za-z0-9-_]*\.[A-Za-z0-9-_]*$)';
        self::assertMatchesRegularExpression($jwtRegex, $jwt);
        self::assertResponseStatusCodeSame(302);

        // 4. Once we're back in SSO, the service parameter is lost, and default behavior occurs
        $client->request('GET', '/authorize');
        self::assertResponseRedirects('/error/no-callback-params', 302);
    }

    public function testOnceMistakenICanFillFormOnceAgain(): void
    {
        $client = self::createClient();
        $client->followRedirects();

        // 2. We expect to see form screen
        $crawler = $client->request('GET', '/authorize', ['service' => 'mock_service_1']);

        $submitButtonNode = $crawler->selectButton('_submit');
        $form = $submitButtonNode->form();

        $incorrectFormData = [
            '_username' => 'john.doe@example.com',
            '_password' => 'definitely-not-right-password',
            '_remember_me' => true,
        ];

        // 2. We're filling form with incorrect data
        $crawler = $client->submit($form, $incorrectFormData);

        // 3. We expect being form to show up with error message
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

        // 4. We're filling form once again but with correct data
        $client->submit($form, $correctFormData);

        // 5. We expect to be redirected correctly
        // since we cannot predict JWT we're checking separately the URL and the token itself
        $response = $client->getResponse();
        $location = $response->headers->get('Location');

        self::assertIsString($location);
        [$url, $jwt] = explode('?token=', $location);

        self::assertSame('https://mock-domain-1.com/mock-url-2', $url);

        $jwtRegex = '(^[A-Za-z0-9-_]*\.[A-Za-z0-9-_]*\.[A-Za-z0-9-_]*$)';
        self::assertMatchesRegularExpression($jwtRegex, $jwt);
        self::assertResponseStatusCodeSame(302);

        // 6. Once we're back in SSO, the service parameter is lost, and default behavior occurs
        $client->request('GET', '/authorize');
        self::assertResponseRedirects('/error/no-callback-params', 302);
    }

    public function testLoggingInToSsoRedirectsToSsoVerifyPasswordPage(): void
    {
        $client = self::createClient();

        // 1. We expect to see form screen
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

        // 2. We're filling form with correct data
        $client->submit($form, $data);

        // 3. We expect to be redirected correctly
        self::assertResponseRedirects('/dashboard/accounts/verify_email', 302);
    }

    public function testLoggingInToSsoRedirectsToSsoDashboardOnceUserHasVerifiedTheirEmail(): void
    {
        $client = self::createClient();

        // 1. We expect to see form screen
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

        // 2. We're filling form with correct data
        $client->submit($form, $data);

        // 3. We expect to be redirected correctly
        self::assertResponseRedirects('/dashboard', 302);
    }
}
