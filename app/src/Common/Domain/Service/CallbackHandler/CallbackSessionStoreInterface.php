<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\CallbackHandler;

use App\Common\Domain\Service\CallbackHandler\RedirectAction\CallbackActionInterface;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use Symfony\Component\HttpFoundation\Request;

interface CallbackSessionStoreInterface
{
    public function initWithRequestData(Request $request): void;

    public function clearSessionState(): void;

    public function getAction(): CallbackActionInterface;

    /**
     * @return null|\App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService null when redirecting to SSO Admin Panel, service if redirecting to service
     */
    public function getService(): ExternalService|null;
}
