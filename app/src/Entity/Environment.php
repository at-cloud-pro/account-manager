<?php

declare(strict_types=1);

namespace App\Entity;

final class Environment
{
    private string $name;
    private string $host;
    private string $url;

    public function __construct(string $name, string $host, string $url)
    {
        $this->name = $name;
        $this->host = $host;
        $this->url = $url;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getHost(): string
    {
        return $this->host;
    }

    public function getUrl(): string
    {
        return $this->url;
    }
}
