<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Tests\Behat\Helper\HttpMethod;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use Behat\Behat\Context\Context;
use Behat\Gherkin\Node\PyStringNode;
use Behat\Gherkin\Node\TableNode;
use Behat\Step\Given;
use Behat\Step\Then;
use Behat\Step\When;
use PHPUnit\Framework\Assert;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Component\BrowserKit\Cookie;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\DataCollector\MessageDataCollector;

final class BrowserContext implements Context
{
    private readonly KernelBrowser $browser;
    private readonly UserRepository $userRepository;

    private Response|null $response = null;
    private Crawler|null $crawler = null;

    public function __construct(KernelBrowser $browser, UserRepository $userRepository)
    {
        $this->browser = $browser;
        $this->userRepository = $userRepository;
    }

    #[Given('I am logged as :email')]
    public function iAmLoggedAs(string $email): void
    {
        $user = $this->userRepository->findOneBy(['email' => $email]);
        Assert::assertInstanceOf(User::class, $user, 'User with this email was not found.');

        $this->browser->loginUser($user, Firewall::NAME_GUI);
    }

    #[Given('I will follow redirects')]
    public function iWillFollowRedirects(): void
    {
        $this->browser->followRedirects();
    }

    #[Given('I follow redirect')]
    public function iFollowRedirect(): void
    {
        $this->browser->followRedirect();
    }

    #[Given('I collect request profile')]
    public function iProfileRequest(): void
    {
        $this->browser->enableProfiler();
    }

    #[When('I go to :url')]
    public function iGoTo(string $url): void
    {
        $this->crawler = $this->browser->request(HttpMethod::GET->value, $url);
        $this->response = $this->browser->getResponse();
    }

    #[Then('I want to be redirected to :url')]
    public function iWantToBeRedirectedTo(string $url): void
    {
        \Webmozart\Assert\Assert::notNull($this->response, 'No response found.');
        $locationHeaderContent = $this->response->headers->get('Location');
        Assert::assertNotNull($locationHeaderContent, 'No location header found.');

        $hostLessUrl = str_replace('http://localhost', '', $locationHeaderContent);
        Assert::assertSame($url, $hostLessUrl);
    }

    #[Then('I should be on :url')]
    public function iShouldBeOn(string $url): void
    {
        Assert::assertNotNull($this->response, 'No response found.');

        $currentUrl = $this->browser->getHistory()->current()->getUri();
        Assert::assertNotNull($currentUrl, 'Cannot determine current url.');

        $hostLessUrl = str_replace('http://localhost', '', $currentUrl);
        Assert::assertSame($url, $hostLessUrl);
    }

    #[Then('I should be on url starting with :url')]
    public function iShouldBeOnUrlStartingWith(string $url): void
    {
        Assert::assertNotNull($this->response, 'No response found.');

        $currentUrl = $this->browser->getHistory()->current()->getUri();
        Assert::assertNotNull($currentUrl, 'Cannot determine current url.');

        $hostLessUrl = str_replace('http://localhost', '', $currentUrl);
        Assert::assertStringStartsWith($url, $hostLessUrl);
    }

    #[Then('I want the response status code to be :code')]
    public function iWantTheResponseStatusCodeToBe(int $code): void
    {
        Assert::assertNotNull($this->response);
        Assert::assertSame($code, $this->response->getStatusCode());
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

        $this->browser->followRedirects();
        $crawler = $this->browser->submitForm("{$formName}[save]", $formData);
        $this->crawler = $crawler;
    }

    #[Then('I click :name')]
    public function iClickLink(string $name): void
    {
        $this->browser->followRedirects();
        $this->crawler = $this->browser->clickLink($name);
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
        $profile = $this->browser->getProfile();
        Assert::assertNotFalse($profile);
        Assert::assertNotNull($profile, 'Request profile is null. Did you enabled profiling?');

        /** @var MessageDataCollector $emailCollector */
        $emailCollector = $profile->getCollector('mailer');
        $messageEvents = $emailCollector->getEvents();

        // Symfony produces two events for each email message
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

        Assert::assertIsString($minimizedJson);

        $cookieJar = $this->browser->getCookieJar();
        $cookieJar->set(new Cookie($name, $minimizedJson));
    }

    #[Then(':name selector exists')]
    public function selectorExists(string $name): void
    {
        Assert::assertNotNull($this->crawler);
        $selector = $this->crawler->filter($name);

        Assert::assertCount(1, $selector);
    }

    #[Then('I want :name input to be :value')]
    public function iWantInputToBe(string $name, string $value): void
    {
        Assert::assertNotNull($this->crawler);
        $emailField = $this->crawler->filter($name);

        Assert::assertSame($value, $emailField->attr('value'));
    }
}
