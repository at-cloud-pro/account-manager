<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Tests\Behat\Helper\AuthenticationHelperTrait;
use App\Tests\Behat\Helper\BrowserTrait;
use App\Tests\Behat\Helper\Module\HttpMethod;
use Behat\Behat\Context\Context;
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

    #[When('I go to :url')]
    public function iGoTo(string $url): void
    {
        $this->request(HttpMethod::GET, $url);
    }

    #[Then('I want to be redirected to :url')]
    public function iWantToBeRedirectedTo(string $url): void
    {
        Assert::assertSame($url, $this->getRedirectionUrl());
    }

    #[Then('I want the response status code to be :code')]
    public function iWantTheResponseStatusCodeToBe(int $code): void
    {
        \Webmozart\Assert\Assert::same($code, $this->getResponseStatusCode());
    }
}
