<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\CallbackHandler\RedirectAction;

final class RedirectToExternalServiceCallbackAction implements CallbackActionInterface
{
    private string $redirectRoute;

    public function __construct(string $host, string $url)
    {
        $this->redirectRoute = $host.$url;
    }

    public function getRedirectRoute(): string
    {
        return $this->redirectRoute;
    }
}
