<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Form\CreateNewEnvironment;

use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalServiceEnvironment;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

final class CreateNewEnvironmentData
{
    #[Assert\NotBlank]
    #[Assert\Length(min: 2, max: 32)]
    public string $name;

    #[Assert\NotBlank]
    public string $host;

    #[Assert\NotBlank]
    public string $url;

    public ExternalService $service;

    public function __construct(ExternalService $service)
    {
        $this->service = $service;
    }

    #[Assert\Callback]
    public function testUrlStartsWithSlash(ExecutionContextInterface $context): void
    {
        $startsWithSlash = str_starts_with($this->url, '/');

        if (!$startsWithSlash) {
            $context->buildViolation('error.form.url_must_starts_with_slash')
                ->atPath('url')
                ->setTranslationDomain('error')
                ->addViolation()
            ;
        }
    }

    #[Assert\Callback()]
    public function testNameDoesNotExistsInService(ExecutionContextInterface $context): void
    {
        $envs = $this->service->getEnvironments();

        $envNames = $envs->map(fn (ExternalServiceEnvironment $env) => $env->getName());

        if (!$envNames->contains($this->name)) {
            return;
        }

        $context->buildViolation('error.form.env_name_must_be_unique_in_service')
            ->atPath('name')
            ->setTranslationDomain('error')
            ->addViolation()
        ;
    }
}
