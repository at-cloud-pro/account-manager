<?php

declare(strict_types=1);

namespace App\Entity;

final class MockService
{
    private string $name;
    private string $canonicalName;

    /** @var ExternalServiceEnvironment[] */
    private array $environments;

    public function __construct(string $name, string $canonicalName, ExternalServiceEnvironment ...$environments)
    {
        $this->name = $name;
        $this->canonicalName = $canonicalName;
        $this->environments = $environments;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getCanonicalName(): string
    {
        return $this->canonicalName;
    }

    /** @return ExternalServiceEnvironment[] */
    public function getEnvironments(): array
    {
        return $this->environments;
    }

    public function getEnvironmentByName(string $name): ExternalServiceEnvironment|null
    {
        foreach ($this->environments as $environment) {
            if ($environment->getName() === $name) {
                return $environment;
            }
        }

        return null;
    }
}
