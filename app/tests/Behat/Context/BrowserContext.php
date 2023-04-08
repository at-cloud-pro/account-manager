<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Tests\Behat\Helper\AuthenticationHelperTrait;
use App\Tests\Behat\Helper\BrowserTrait;
use App\Tests\Behat\Helper\Module\HttpMethod;
use Behat\Behat\Context\Context;
use Behat\Behat\Tester\Exception\PendingException;
use Behat\Gherkin\Node\PyStringNode;
use Behat\Gherkin\Node\TableNode;
use Behat\Step\Given;
use Behat\Step\Then;
use Behat\Step\When;
use PHPUnit\Framework\Assert;
use Symfony\Component\BrowserKit\Cookie;
use Symfony\Component\Mailer\DataCollector\MessageDataCollector;

final class BrowserContext implements Context
{
    use BrowserTrait;
    use AuthenticationHelperTrait;

    #[Given('I am logged as :email')]
    public function iAmLoggedAs(string $email): void
    {
        $user = $this->getUserByEmail($email);
        Assert::assertNotNull($user);

        $this->authenticate($user, Firewall::NAME_GUI);
    }

    #[Given('I will follow redirects')]
    public function iWillFollowRedirects(): void
    {
        $this->followRedirects();
    }

    #[Given('I follow redirect')]
    public function iFollowRedirect(): void
    {
        $this->followRedirect();
    }

    #[Given('I collect request profile')]
    public function iProfileRequest(): void
    {
        $this->enableProfiler();
    }

    #[When('I go to :url')]
    public function iGoTo(string $url): void
    {
        $crawler = $this->request(HttpMethod::GET, $url);
        $this->crawler = $crawler;
    }

    #[Then('I want to be redirected to :url')]
    public function iWantToBeRedirectedTo(string $url): void
    {
        Assert::assertSame($url, $this->getRedirectionUrl());
    }

    #[Then('I should be on :url')]
    public function iShouldBeOn(string $url): void
    {
        Assert::assertSame($url, $this->getCurrentUrl());
    }

    #[Then('I should be on url starting with :url')]
    public function iShouldBeOnUrlStartingWith(string $url): void
    {
        Assert::assertStringStartsWith($url, $this->getCurrentUrl());
    }

    #[Then('I want the response status code to be :code')]
    public function iWantTheResponseStatusCodeToBe(int $code): void
    {
        \Webmozart\Assert\Assert::same($code, $this->getResponseStatusCode());
    }

    #[Then('I want to submit the :form_name form with data:')]
    public function iWantToSubmitForm(string $formName, TableNode $table): void
    {
        $rows = $table->getRows();

        $formData = [];
        foreach ($rows as $row) {
            $key = $this->parseFormFieldName($formName, $row[0]);
            $formData[$key] = $row[1];
        }

        $this->submitForm($formName, $formData);
    }

    #[Then('I click link named :name')]
    public function iClickLink(string $name): void
    {
        $this->click($name);
    }

    private function parseFormFieldName(string $name, string $field): string
    {
        if (str_contains($field, '.')) {
            $elements = explode('.', $field);

            $converted = $name;
            foreach ($elements as $element) {
                $converted .= "[{$element}]";
            }

            return $converted;
        }

        return "{$name}[{$field}]";
    }

    #[Then('I want :amount email to be sent')]
    public function iWantEmailToBeSent(int $amount): void
    {
        $profile = $this->getProfile();
        Assert::assertNotNull($profile, 'Request profile is null. Did you enabled profiling?');

        /** @var MessageDataCollector $emailCollector */
        $emailCollector = $profile->getCollector('mailer');
        $messageEvents = $emailCollector->getEvents();
        Assert::assertCount($amount * 2, $messageEvents->getMessages());
    }

    #[Then('I want to have :name cookie with content:')]
    public function iHaveCookie(string $name, PyStringNode $content): void
    {
        $cookieJar = $this->browser->getCookieJar();
        $cookie = $cookieJar->get($name);

        Assert::assertNotNull($cookie);

        $minimizedJson = json_encode(json_decode($content->getRaw(), true));
        Assert::assertSame($minimizedJson, $cookie->getValue());
    }

    #[Then('I do not want to have cookies')]
    public function iDontWantToHaveCookies(): void
    {
        $cookieJar = $this->browser->getCookieJar();
        $cookies = $cookieJar->all();

        // symfony mock session id cookie will be always
        Assert::assertCount(1, $cookies);
    }

    #[Given('I have :name cookie with content:')]
    public function iHaveCookieWithContent(string $name, PyStringNode $content): void
    {
        $minimizedJson = json_encode(json_decode($content->getRaw(), true));

        $cookieJar = $this->browser->getCookieJar();
        $cookieJar->set(new Cookie($name, $minimizedJson));
    }

    #[Then(':name selector exists')]
    public function selectorExists(string $name): void
    {
        $selector = $this->crawler->filter($name);

        Assert::assertCount(1, $selector);
    }

    #[Then('I want :name input to be :value')]
    public function iWantInputToBe(string $name, string $value)
    {
        $emailField = $this->crawler->filter($name);

        Assert::assertSame($value, $emailField->attr('value'));
    }
}
