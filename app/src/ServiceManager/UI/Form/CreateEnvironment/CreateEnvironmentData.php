<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\CreateEnvironment;

use App\ServiceManager\Domain\ServiceEnvironmentType;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceEnvironment;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

final class CreateEnvironmentData
{
    #[Assert\NotBlank]
    #[Assert\Length(min: 2, max: 32)]
    public string $name;

    #[Assert\NotBlank]
    public string $host;

    #[Assert\NotBlank]
    public string $url;

    public ServiceEnvironmentType $type;

    public Service $service;

    public function __construct(Service $service)
    {
        $this->service = $service;
    }

    #[Assert\Callback]
    public function testUrlStartsWithSlash(ExecutionContextInterface $context): void
    {
        $startsWithSlash = str_starts_with($this->url, '/');

        if (!$startsWithSlash) {
            $context->buildViolation('create_new_environment.form_errors.url_must_starts_with_slash')
                ->atPath('url')
                ->setTranslationDomain('service')
                ->addViolation()
            ;
        }
    }

    #[Assert\Callback]
    public function testNameDoesNotExistsInService(ExecutionContextInterface $context): void
    {
        $envs = $this->service->getEnvironments();

        $envNames = $envs->map(fn (ServiceEnvironment $env) => $env->getName());

        if (!$envNames->contains($this->name)) {
            return;
        }

        $context->buildViolation('create_new_environment.form_errors.env_name_must_be_unique_in_service')
            ->atPath('name')
            ->setTranslationDomain('service')
            ->addViolation()
        ;
    }
}
