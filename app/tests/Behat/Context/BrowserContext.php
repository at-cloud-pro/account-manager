<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Tests\Behat\Helper\AuthenticationHelperTrait;
use App\Tests\Behat\Helper\BrowserTrait;
use App\Tests\Behat\Helper\Module\HttpMethod;
use Behat\Behat\Context\Context;
use Behat\Gherkin\Node\TableNode;
use Behat\Step\Given;
use Behat\Step\Then;
use Behat\Step\When;
use PHPUnit\Framework\Assert;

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
        $uri = $this->browser->getHistory()->current()->getUri();
        Assert::assertSame($this->removeHostFromUrl($uri), $this->getCurrentUrl());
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
        foreach ($rows as $index => $row) {
            if ($index === 0) {
                continue;
            }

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
        if(str_contains($field, '.')){
            $elements = explode('.', $field);

            $converted = $name;
            foreach ($elements as $element)
            {
                $converted .= "[{$element}]";
            }

            return $converted;
        }

        return "{$name}[{$field}]";
    }
}
