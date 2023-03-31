<?php

declare(strict_types=1);

namespace App\Tests\Behat\Helper;

use App\Tests\Behat\Helper\Module\HttpMethod;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Service\Attribute\Required;
use Webmozart\Assert\Assert;

trait RestClientTrait
{
    private KernelBrowser $browser;

    private Response|null $response = null;

    /** @var array<string, string> */
    private array $headers = [];

    #[Required]
    public function setBrowser(KernelBrowser $browser): void
    {
        $this->browser = $browser;
    }

    public function request(HttpMethod $method, string $url): void
    {
        $this->browser->request($method->value, $url, server: $this->headers);
        $this->response = $this->browser->getResponse();
    }

    public function dumpResponse(): void
    {
        Assert::notNull($this->response, 'Response does not exist. Did you sent the request?');
        Assert::notNull($this->response->getContent(), 'Response content is null.');
        Assert::notEmpty($this->response->getContent(), 'Response content is empty. It is valid only for 204 HTTP response.');

        dump($this->response->getContent());
    }

    /** @return null|array<mixed> null returned when HTTP status is 204, array otherwise */
    public function getResponseContentAsArray(): array|null
    {
        Assert::notNull($this->response, 'Response does not exist. Did you sent the request?');
        Assert::notNull($this->response->getContent(), 'Response content is null.');
        Assert::notEmpty($this->response->getContent(), 'Response content is empty. It is valid only for 204 HTTP response.');

        if (Response::HTTP_NO_CONTENT === $this->response->getStatusCode()) {
            return null;
        }

        $content = json_decode($this->response->getContent(), true);
        Assert::same(
            JSON_ERROR_NONE,
            json_last_error(),
            'Failed decoding the response content from JSON. Is the response showing the HTML instead of JSON?'
        );

        return $content;
    }

    public function getResponseStatusCode(): int
    {
        Assert::notNull($this->response);

        return $this->response->getStatusCode();
    }

    public function authenticate(User $user, string $firewallName): void
    {
        $this->browser->loginUser($user, $firewallName);
    }

    public function setUpHeader(string $name, string $value): void
    {
        $this->headers["HTTP_{$name}"] = $value;
    }
}
