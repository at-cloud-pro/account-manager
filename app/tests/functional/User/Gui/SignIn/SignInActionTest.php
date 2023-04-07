<?php

declare(strict_types=1);

namespace App\Tests\functional\User\Gui\SignIn;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Common\UI\Cookie\CookieKey;
use App\ExternalService\Domain\ExternalServiceStatus;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use App\Tests\helper\AccountForTestTrait;
use App\Tests\helper\ExternalServiceForTestTrait;
use App\Tests\helper\TestDatabaseWalkerTrait;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\BrowserKit\Cookie;
use Symfony\Component\BrowserKit\CookieJar;
use Symfony\Component\DomCrawler\Crawler;

/**
 * @internal
 *
 * @covers \App\User\UI\Controller\Gui\SignIn\SignInAction
 */
final class SignInActionTest extends WebTestCase
{
    use AccountForTestTrait;
    use TestDatabaseWalkerTrait;
    use ExternalServiceForTestTrait;

    public function testEntryWithoutCallbackUrl(): void
    {
        $client = self::createClient();

        $client->request('GET', '/authorize');
        self::assertResponseRedirects('/error/no-callback-params', 302);
    }

    public function testAttemptToLogInWithCorrectDataAndRememberMeFeature(): void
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
        self::assertResponseHasCookie('remembered_users');

        $jar = $client->getCookieJar();

        /** @var Cookie $cookie */
        $cookie = $jar->get('remembered_users');
        self::assertSame('[{"name":"John Doe","email":"john.doe@example.com"}]', $cookie->getValue());
    }

    public function testAttemptToLogInWithCorrectDataWithoutRememberMeFeature(): void
    {
        $client = self::createClient();

        $crawler = $client->request('GET', '/authorize', ['service' => 'mock_service_1']);

        $submitButtonNode = $crawler->selectButton('sign_in_form[save]');
        $form = $submitButtonNode->form();

        self::assertSame('POST', $form->getMethod());

        $data = [
            'sign_in_form[email]' => 'john.doe@example.com',
            'sign_in_form[password]' => 'awesomejoe',
        ];

        $client->submit($form, $data);
        self::assertResponseRedirects('/redirect_to_external_service');
        self::assertResponseNotHasCookie('remembered_users');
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
        ];

        $crawler = $client->submit($form, $incorrectFormData);

        self::assertResponseIsSuccessful();
        self::assertSame('http://localhost/authorize', $client->getRequest()->getUri());

        $submitButtonNode = $crawler->selectButton('sign_in_form[save]');
        $form = $submitButtonNode->form();

        $correctFormData = [
            'sign_in_form[email]' => 'john.doe@example.com',
            'sign_in_form[password]' => 'awesomejoe',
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

        $data = [
            // john has not verified his email (fixtures)
            'sign_in_form[email]' => 'john.doe@example.com',
            'sign_in_form[password]' => 'awesomejoe',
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

        $data = [
            // alice has verified her email (fixtures)
            'sign_in_form[email]' => 'alice.doe@example.com',
            'sign_in_form[password]' => 'awesomealice',
        ];

        $client->submit($form, $data);
        self::assertResponseRedirects('/dashboard', 302);
    }

    /**
     * Scenario steps:
     * __Given__ user is logged in as normal user
     * __Given__ browser has remembered user by cookie.
     *
     * __When__ user is directed to login page by admin panel
     * __Then__ user will initially see the fast login button
     * __Then__ user will see the button to use form instead
     * __Then__ user will see the sign-up proposition
     *
     * __When__ user is directed to login page by external service
     * __Then__ user will initially see the fast login button
     * __Then__ user will see the button to use form instead
     * __Then__ user will see the sign-up proposition
     */
    public function testCanSkipFormOnceLoggedIn(): void
    {
        $browser = self::createClient();

        /** @var User $user */
        $user = $this->getDatabaseEntity(User::class, ['email' => 'alice.doe@example.com']);

        $cookieJar = $browser->getCookieJar();
        $cookie = new Cookie(CookieKey::REMEMBERED_USERS, '[{"name":"Alice Doe","email":"alice.doe@example.com"}]');
        $cookieJar->set($cookie);

        $browser->loginUser($user, Firewall::NAME_GUI);

        // Case #1
        $crawler = $browser->request('GET', '/authorize?service=sso');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('[data-phpunit-hook=current-user]');
        $link = $crawler->filter('[data-phpunit-hook=current-user]');
        self::assertSelectorLinkDirectsTo($link, 'http://localhost/dashboard');
        self::assertSelectorExists('[data-phpunit-hook=skip-to-form]');

        self::assertSelectorExists('[data-phpunit-hook=sign-up-box]');
        $signUpBox = $crawler->filter('[data-phpunit-hook=sign-up-box]');
        self::assertSelectorLinkDirectsTo($signUpBox->filter('a'), 'http://localhost/sign_up');

        // Case #2
        $crawler = $browser->request('GET', '/authorize?service=mock_service_1');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('[data-phpunit-hook=current-user]');
        $link = $crawler->filter('[data-phpunit-hook=current-user]');
        self::assertSelectorLinkDirectsTo($link, 'http://localhost/redirect_to_external_service');
        self::assertSelectorExists('[data-phpunit-hook=skip-to-form]');

        self::assertSelectorExists('[data-phpunit-hook=sign-up-box]');
        $signUpBox = $crawler->filter('[data-phpunit-hook=sign-up-box]');
        self::assertSelectorLinkDirectsTo($signUpBox->filter('a'), 'http://localhost/sign_up');
    }

    /**
     * Scenario steps:
     * __Given__ user is not logged in
     * __Given__ browser has remembered admin user by cookie.
     *
     * __When__ user want to sign in to admin panel
     * __Then__ user will initially see the fast login button
     * __Then__ user will see the button to use form instead
     * __Then__ user will see the sign-up proposition
     *
     * __When__ user want to sign in to external
     * __Then__ user will initially see the fast login button
     * __Then__ user will see the button to use form instead
     * __Then__ user will see the sign-up proposition
     */
    public function testUserIsLoggedOutButRememberedFromCookie(): void
    {
        // Given
        $browser = self::createClient();
        $cookieJar = $browser->getCookieJar();
        $cookie = new Cookie(CookieKey::REMEMBERED_USERS, '[{"name":"John Doe","email":"john.doe@example.com"}]');
        $cookieJar->set($cookie);

        // Case #1
        $crawler = $browser->request('GET', '/authorize?service=sso');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('[data-phpunit-hook=remembered-cookie-user]');
        $link = $crawler->filter('[data-phpunit-hook=remembered-cookie-user]');
        self::assertSelectorLinkDirectsTo($link, 'http://localhost/authorize?fill_with_email=john.doe@example.com&show_sign_in_form=1');
        self::assertSelectorExists('[data-phpunit-hook=skip-to-form]');

        self::assertSelectorExists('[data-phpunit-hook=sign-up-box]');
        $signUpBox = $crawler->filter('[data-phpunit-hook=sign-up-box]');
        self::assertSelectorLinkDirectsTo($signUpBox->filter('a'), 'http://localhost/sign_up');

        // Case #2
        $crawler = $browser->request('GET', '/authorize?service=mock_service_1');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('[data-phpunit-hook=remembered-cookie-user]');
        $link = $crawler->filter('[data-phpunit-hook=remembered-cookie-user]');
        self::assertSelectorLinkDirectsTo($link, 'http://localhost/authorize?fill_with_email=john.doe@example.com&show_sign_in_form=1');
        self::assertSelectorExists('[data-phpunit-hook=skip-to-form]');

        self::assertSelectorExists('[data-phpunit-hook=sign-up-box]');
        $signUpBox = $crawler->filter('[data-phpunit-hook=sign-up-box]');
        self::assertSelectorLinkDirectsTo($signUpBox->filter('a'), 'http://localhost/sign_up');
    }

    /**
     * Scenario steps:
     * __Given__ user is logged in as normal user
     * __Given__ browser has remembered other user by cookie.
     *
     * __When__ user is directed to login page
     * __Then__ user will see fast login for currently logged in account
     * __Then__ user will see fast login for previously logged in account
     * __Then__ user will see the button to use form instead
     * __Then__ user will see the sign-up proposition
     */
    public function testIfAllAccountsWillShowOnceSet(): void
    {
        $browser = self::createClient();

        /** @var User $user */
        $user = $this->getDatabaseEntity(User::class, ['email' => 'alice.doe@example.com']);

        $cookieJar = $browser->getCookieJar();
        $cookie = new Cookie(CookieKey::REMEMBERED_USERS, '[{"name":"John Doe","email":"john.doe@example.com"}]');
        $cookieJar->set($cookie);

        $browser->loginUser($user, Firewall::NAME_GUI);

        // Case #1
        $crawler = $browser->request('GET', '/authorize?service=sso');

        self::assertResponseIsSuccessful();

        self::assertSelectorExists('[data-phpunit-hook=current-user]');
        $link = $crawler->filter('[data-phpunit-hook=current-user]');

        self::assertSelectorLinkDirectsTo($link, 'http://localhost/dashboard');
        self::assertSelectorExists('[data-phpunit-hook=skip-to-form]');

        self::assertSelectorExists('[data-phpunit-hook=remembered-cookie-user]');
        $link = $crawler->filter('[data-phpunit-hook=remembered-cookie-user]');
        self::assertSelectorLinkDirectsTo($link, 'http://localhost/authorize?fill_with_email=john.doe@example.com&show_sign_in_form=1');
        self::assertSelectorExists('[data-phpunit-hook=skip-to-form]');

        self::assertSelectorExists('[data-phpunit-hook=sign-up-box]');
        $signUpBox = $crawler->filter('[data-phpunit-hook=sign-up-box]');
        self::assertSelectorLinkDirectsTo($signUpBox->filter('a'), 'http://localhost/sign_up');
    }

    /**
     * Scenario steps:
     * __Given__ user has cookie.
     *
     * __When__ user want to use the form instead
     * __Then__ user will see the login form
     * __Then__ user will see the sign-up proposition
     */
    public function testUserCanForceLoginWithForm(): void
    {
        $browser = self::createClient();

        $cookieJar = new CookieJar();
        $cookie = new Cookie(CookieKey::REMEMBERED_USERS, '[{"name":"Alice Doe","email":"alice.doe@example.com"}]');
        $cookieJar->set($cookie);

        $crawler = $browser->request('GET', '/authorize?service=mock_service_1&show_sign_in_form=1');
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('[data-phpunit-hook=sign-in-form]');

        self::assertSelectorExists('[data-phpunit-hook=sign-up-box]');
        $signUpBox = $crawler->filter('[data-phpunit-hook=sign-up-box]');
        self::assertSelectorLinkDirectsTo($signUpBox->filter('a'), 'http://localhost/sign_up');
    }

    /**
     * Scenario steps:
     * __Given__ user has cookie.
     *
     * __When__ user want to use the form instead
     * __Then__ user will see the login form and will have the form email field filled with value from cookie
     * __Then__ user will see the sign-up proposition
     */
    public function testUserCanForceLoginWithFormAndHaveEmailFieldFilled(): void
    {
        $browser = self::createClient();

        $cookieJar = new CookieJar();
        $cookie = new Cookie(CookieKey::REMEMBERED_USERS, '[{"name":"Alice Doe","email":"alice.doe@example.com"}]');
        $cookieJar->set($cookie);

        $crawler = $browser->request('GET', '/authorize?service=mock_service_1&fill_with_email=alice.doe@example.com&show_sign_in_form=1');
        self::assertResponseIsSuccessful();
        $emailField = $crawler->filter('#sign_in_form_email');
        self::assertSame('alice.doe@example.com', $emailField->attr('value'));

        self::assertSelectorExists('[data-phpunit-hook=sign-up-box]');
        $signUpBox = $crawler->filter('[data-phpunit-hook=sign-up-box]');
        self::assertSelectorLinkDirectsTo($signUpBox->filter('a'), 'http://localhost/sign_up');
    }

    public function testUserWillSeeAnErrorPageWhenServiceIsDisabled(): void
    {
        $client = self::createClient();

        $serviceName = 'mock_service_1';

        /** @var ExternalService $service */
        $service = $this->getServiceByCanonicalName($serviceName);

        /** @var ExternalServiceRepository $serviceRepository */
        $serviceRepository = $this->getContainer()->get(ExternalServiceRepository::class);
        $service->updateStatus(ExternalServiceStatus::inactive());

        $serviceRepository->save($service, true);

        $client->request('GET', '/authorize', ['service' => $service->getCanonicalName()]);

        self::assertResponseRedirects('/error/external-service-disabled');
    }

    private static function assertSelectorLinkDirectsTo(Crawler $link, string $expectedUrl): void
    {
        $givenUrl = $link->first()->attr('href');
        self::assertSame($expectedUrl, $givenUrl);
    }
}
