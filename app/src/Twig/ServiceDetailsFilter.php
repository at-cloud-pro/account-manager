<?php

declare(strict_types=1);

namespace App\Twig;

use App\Repository\MockServiceRepository;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class ServiceDetailsFilter extends AbstractExtension
{
    private MockServiceRepository $serviceRepository;

    public function __construct(MockServiceRepository $serviceRepository)
    {
        $this->serviceRepository = $serviceRepository;
    }

    /** @return TwigFunction[] */
    public function getFunctions(): array
    {
        return [
            new TwigFunction('callerService', fn (string $canonicalName) => $this->serviceRepository->findOneByCanonicalName($canonicalName)),
        ];
    }
}
