<?php

declare(strict_types=1);

namespace App\Entity;

use App\Doctrine\Type\NormalizableInterface;
use JetBrains\PhpStorm\ArrayShape;
use Webmozart\Assert\Assert;

final class ExternalServiceEnvironment implements NormalizableInterface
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

    public function toArray(): array
    {
        return [
            'name' =>$this->name,
            'host' =>$this->host,
            'url' =>$this->url,
        ];
    }

    public static function fromArray(array $serialized): static
    {
        Assert::keyExists($serialized, 'name');
        Assert::keyExists($serialized, 'host');
        Assert::keyExists($serialized, 'url');

        Assert::string($serialized['name']);
        Assert::string($serialized['host']);
        Assert::string($serialized['url']);
        
        return new self($serialized['name'], $serialized['host'], $serialized['url']);
    }
}
