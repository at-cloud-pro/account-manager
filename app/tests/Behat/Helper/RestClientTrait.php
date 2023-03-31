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
    private readonly KernelBrowser $browser;

    private Response|null $response = null;

    private array $headers = [];

    #[Required]
    public function setBrowser(KernelBrowser $browser): void
    {
        $this->browser = $browser;
    }

    public function request(HttpMethod $method, string $url): void
    {
        $this->browser->request($method->value, $url, server:  $this->headers);
        $this->response = $this->browser->getResponse();
    }

    public function getResponseContentAsArray(): array
    {
        Assert::notNull($this->response);
        Assert::notNull($this->response->getContent());

        $content = json_decode($this->response->getContent(), true);
        Assert::same(JSON_ERROR_NONE, json_last_error());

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
