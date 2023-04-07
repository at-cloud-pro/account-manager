<?php

declare(strict_types=1);

namespace App\Tests\Behat\Helper;

use App\Tests\Behat\Helper\Module\HttpMethod;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Service\Attribute\Required;
use Webmozart\Assert\Assert;

trait BrowserTrait
{
    private KernelBrowser $browser;

    private Crawler $crawler;

    private Response|null $response = null;

    #[Required]
    public function setBrowser(KernelBrowser $browser): void
    {
        $this->browser = $browser;
    }

    public function followRedirects(): void
    {
        $this->browser->followRedirects();
    }

    public function followRedirect(): void
    {
        $this->browser->followRedirect();
    }

    public function enableProfiler(): void
    {
        $this->browser->enableProfiler();
    }

    public function getProfile(): \Symfony\Component\HttpKernel\Profiler\Profile|false|null
    {
        return $this->browser->getProfile();
    }

    public function request(HttpMethod $method, string $url): Crawler
    {
        $crawler = $this->browser->request($method->value, $url);
        $this->response = $this->browser->getResponse();

        return $crawler;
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

    public function getRedirectionUrl(): string
    {
        Assert::notNull($this->response, 'No response found.');
        $locationHeaderContent = $this->response->headers->get('Location');
        Assert::notNull($locationHeaderContent, 'No location header found.');

        return $this->removeHostFromUrl($locationHeaderContent);
    }

    public function getCurrentUrl(): string
    {
        Assert::notNull($this->response, 'No response found.');
        $currentUrl = $this->browser->getHistory()->current()->getUri();

        Assert::notNull($currentUrl, 'Cannot determine current url.');

        return $this->removeHostFromUrl($currentUrl);
    }

    public function removeHostFromUrl(string $url): string
    {
        return str_replace('http://localhost', '', $url);
    }

    protected function getCrawler(): Crawler
    {
        return $this->crawler;
    }

    public function getBrowser(): KernelBrowser
    {
        return $this->browser;
    }

    public function click(string $name): void
    {
        $this->browser->followRedirects();
        $this->crawler = $this->browser->clickLink($name);
    }

    /**
     * @param mixed[] $values
     */
    public function submitForm(string $formName, array $values): void
    {
        $this->browser->followRedirects();
        $crawler = $this->browser->submitForm("{$formName}[save]", $values);
        $this->crawler = $crawler;
    }
}
