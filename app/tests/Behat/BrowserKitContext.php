<?php

declare(strict_types=1);

namespace App\Tests\Behat;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use Behat\Behat\Context\Context;
use PHPUnit\Framework\Assert;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

final class BrowserKitContext implements Context
{
    private readonly KernelBrowser $browser;
    private UserRepository $userRepository;

    public function __construct(KernelBrowser $browser, UserRepository $userRepository)
    {
        $this->browser = $browser;
        $this->userRepository = $userRepository;
    }

    /** @Given I am logged as :email */
    public function iAmLoggedAs(string $email): void
    {
        $user = $this->userRepository->findOneBy(['email' => $email]);

        Assert::assertNotNull($user);

        $this->browser->loginUser($user, Firewall::NAME_GUI);
    }

    /** @When I go to :url */
    public function iGoTo(string $url): void
    {
        $this->browser->request('GET', $url);
    }

    /** @Then I want the response status code to be :code */
    public function iWantTheResponseStatusCodeToBe(int $code): void
    {
        $response = $this->browser->getResponse();

        Assert::assertSame($code, $response->getStatusCode());
    }

    /** @Then I want to be redirected to :url */
    public function iWantToBeRedirectedTo(string $url): void
    {
        $response = $this->browser->getResponse();
        $locationHeaderContent = $response->headers->get('Location');

        Assert::assertNotNull($locationHeaderContent);

        $actualDomainLessUrl = str_replace('http://localhost', '', $locationHeaderContent);

        Assert::assertSame($url, $actualDomainLessUrl);
    }
}
