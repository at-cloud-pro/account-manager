<?php

declare(strict_types=1);

namespace App\Service\Callback\RedirectAction;

use App\Service\Callback\EnvironmentAwareService\EnvironmentAwareServiceInterface;

final class RedirectToExternalServiceCallbackAction implements CallbackActionInterface
{
    private EnvironmentAwareServiceInterface $environmentAwareService;

    public function __construct(EnvironmentAwareServiceInterface $environmentAwareService)
    {
        $this->environmentAwareService = $environmentAwareService;
    }

    public function getRedirectRoute(): string
    {
        $environment = $this->environmentAwareService->getEnvironment();

        return $environment->getHost().$environment->getUrl();
    }
}
