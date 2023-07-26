<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\EditEnvironment;

use App\ServiceManager\Domain\ServiceEnvironmentType;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceEnvironment;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

final class EditEnvironmentData
{
    public readonly Uuid $environmentId;
    public readonly Service $service;

    #[Assert\NotBlank]
    #[Assert\Length(min: 2, max: 32)]
    public string $name;

    #[Assert\NotBlank]
    public string $host;

    #[Assert\NotBlank]
    public string $url;

    public ServiceEnvironmentType $type;

    public function __construct(ServiceEnvironment $environment, Service $service)
    {
        $this->environmentId = $environment->getId();
        $this->name = $environment->getName();
        $this->host = $environment->getHost();
        $this->url = $environment->getUrl();
        $this->type = $environment->getType();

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

    #[Assert\Callback]
    public function testNameDoesNotExistsInService(ExecutionContextInterface $context): void
    {
        $envs = $this->service->getEnvironments();

        $matchingEnvs = $envs->filter(fn (ServiceEnvironment $env) => $env->getName() === $this->name);

        if (0 === $matchingEnvs->count()) {
            return;
        }

        /** @var Service $existing */
        $existing = $matchingEnvs->getValues()[0];

        if ($this->environmentId === $existing->getId()) {
            return;
        }

        $context->buildViolation('error.form.env_name_must_be_unique_in_service')
            ->atPath('name')
            ->setTranslationDomain('error')
            ->addViolation()
        ;
    }
}
