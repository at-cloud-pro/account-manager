<?php

declare(strict_types=1);

namespace App\Entity;

final class Service
{
    private string $name;
    private string $canonicalName;
    /** @var Environment[] */
    private array $environments;

    public function __construct(string $name, string $canonicalName, Environment ...$environments)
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

    /** @return Environment[] */
    public function getEnvironments(): array
    {
        return $this->environments;
    }

    public function getEnvironmentByName(string $name): Environment|null
    {
        foreach ($this->environments as $environment) {
           if($environment->getName() === $name){
               return $environment;
           }
        }
        
        return null;
    }
}
