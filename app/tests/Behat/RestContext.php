<?php

declare(strict_types=1);

namespace App\Tests\Behat;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use Behat\Behat\Context\Context;
use Behat\Behat\Tester\Exception\PendingException;
use Behat\Gherkin\Node\PyStringNode;
use PHPUnit\Framework\Assert;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

final class RestContext implements Context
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

    /** @When I send a :method request to :url */
    public function iSendRequest(string $method, string $url, PyStringNode|null $body): void
    {
        if ($body) {
            dd($body);
        }
        $this->browser->request('GET', $url);
    }

    /** @Then I want the response status code to be :code */
    public function iWantTheResponseStatusCodeToBe(int $code): void
    {
        $response = $this->browser->getResponse();

        Assert::assertSame($code, $response->getStatusCode());
    }

    /**
     * @Then I want body to be $/
     */
    public function iWantBodyToBe(PyStringNode $string)
    {
    }
}
