<?php

declare(strict_types=1);

namespace App\Tests\Behat\Context;

use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\Tests\Behat\Helper\AuthenticationHelperTrait;
use App\Tests\Behat\Helper\JsonTraverseTrait;
use App\Tests\Behat\Helper\Module\HttpMethod;
use App\Tests\Behat\Helper\Module\StructureTraversePath;
use App\Tests\Behat\Helper\RestClientTrait;
use Behat\Behat\Context\Context;
use Behat\Gherkin\Node\PyStringNode;
use Behat\Step\Given;
use Behat\Step\Then;
use Behat\Step\When;
use Webmozart\Assert\Assert;

final class RestContext implements Context
{
    use RestClientTrait;
    use JsonTraverseTrait;
    use AuthenticationHelperTrait;

    #[Given('I am authenticated as :email')]
    public function iAmAuthenticatedAs(string $email): void
    {
        $user = $this->getUserByEmail($email);
        Assert::notNull($user);

        $this->authenticate($user, Firewall::NAME_API);
    }

    #[Given('I set up HTTP header :name with value :value')]
    public function iSetupHeader(string $name, string $value): void
    {
        $this->setUpHeader($name, $value);
    }

    #[When('I send a :method request to :url')]
    public function iSendRequest(string $method, string $url): void
    {
        $this->request(HttpMethod::from($method), $url);
    }

    #[Then('I dump the response')]
    public function iDumpTheResponse(): void
    {
        $this->dumpResponse();
    }

    #[Then('I want the path :path in the response to be type :type')]
    public function iWantThePathInTheResponseToBeType(string $path, string $expectedType): void
    {
        $response = $this->getResponseContentAsArray();
        Assert::notNull($response);

        $value = $this->traverse($response, StructureTraversePath::fromString($path));

        switch ($expectedType) {
            case 'int':
                Assert::integer($value);

                break;

            case 'string':
                Assert::string($value);

                break;
        }
    }

    #[Then('I want the path :path in the response to be boolean :expected_boolean_value')]
    public function iWantThePathInTheResponseToBeBoolean(string $path, bool $expectedBooleanValue): void
    {
        $response = $this->getResponseContentAsArray();
        Assert::notNull($response);

        $actualValue = $this->traverse($response, StructureTraversePath::fromString($path));

        Assert::same($actualValue, $expectedBooleanValue);
    }

    #[Then('I want the path :path in the response to have value :expectedValue')]
    public function iWantThePathInTheResponseToHaveValue(string $path, mixed $expectedValue): void
    {
        $response = $this->getResponseContentAsArray();
        Assert::notNull($response);

        $actualValue = $this->traverse($response, StructureTraversePath::fromString($path));

        Assert::same($actualValue, $expectedValue);
    }

    #[Then('I want the path :path in the response to be:')]
    public function iWantThePathInTheResponseToBe(string $path, PyStringNode $content): void
    {
        $response = $this->getResponseContentAsArray();
        Assert::notNull($response);

        $actualValue = $this->traverse($response, StructureTraversePath::fromString($path));
        $expectedValue = json_decode($content->getRaw(), true);

        Assert::same(JSON_ERROR_NONE, json_last_error());
        Assert::same($actualValue, $expectedValue);
    }

    #[Then('I want the response status code to be :code')]
    public function iWantTheResponseStatusCodeToBe(int $code): void
    {
        Assert::same($code, $this->getResponseStatusCode());
    }

    #[Then('I want the response to be:')]
    public function iWantTheResponseToBe(PyStringNode $body): void
    {
        $expected = $this->getResponseContentAsArray();
        $actual = json_decode($body->getRaw(), true);

        Assert::same(JSON_ERROR_NONE, json_last_error());
        Assert::eq($actual, $expected);
    }
}
