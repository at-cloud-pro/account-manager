<?php

declare(strict_types=1);

namespace App\Service\CallbackHandler\RedirectAction;

use App\Entity\ExternalServiceEnvironment;

final class RedirectToExternalServiceCallbackAction implements CallbackActionInterface
{
    private ExternalServiceEnvironment $environment;

    public function __construct(ExternalServiceEnvironment $environment)
    {
        $this->environment = $environment;
    }

    public function getRedirectRoute(): string
    {
        return $this->environment->getHost().$this->environment->getUrl();
    }
}
