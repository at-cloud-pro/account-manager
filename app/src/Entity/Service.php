<?php

declare(strict_types=1);

namespace App\Entity;

final class Service
{
    private string $name;
    private string $canonicalName;
    private string $host;
    private string $url;
    private string $environment;

    public function __construct(string $name, string $canonicalName, string $host, string $url, string $environment)
    {
        $this->name = $name;
        $this->canonicalName = $canonicalName;
        $this->host = $host;
        $this->url = $url;
        $this->environment = $environment;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getCanonicalName(): string
    {
        return $this->canonicalName;
    }

    public function getHost(): string
    {
        return $this->host;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function getEnvironment(): string
    {
        return $this->environment;
    }
}
