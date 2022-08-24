<?php

declare(strict_types=1);

namespace App\Twig;

use App\Repository\ServiceRepository;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

final class ServiceDetailsFilter extends AbstractExtension
{
    private ServiceRepository $serviceRepository;

    public function __construct(ServiceRepository $serviceRepository)
    {
        $this->serviceRepository = $serviceRepository;
    }

    /** @return TwigFunction */
    public function getFunctions(): array
    {
        return [
            new TwigFunction('callerService', fn(string $canonicalName) => $this->serviceRepository->findOneByCanonicalName($canonicalName)),
        ];
    }
}