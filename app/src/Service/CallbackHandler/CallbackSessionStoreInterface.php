<?php

declare(strict_types=1);

namespace App\Service\CallbackHandler;

use App\Entity\ExternalService;
use App\Service\CallbackHandler\RedirectAction\CallbackActionInterface;
use Symfony\Component\HttpFoundation\Request;

interface CallbackSessionStoreInterface
{
    public function initWithRequestData(Request $request): void;

    public function clearSessionState(): void;

    public function getAction(): CallbackActionInterface;

    /**
     * @return null|\App\Entity\ExternalService null when redirecting to SSO Admin Panel, service if redirecting to service
     */
    public function getService(): ExternalService|null;
}
