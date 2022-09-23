<?php

declare(strict_types=1);

namespace App\Service\CallbackHandler;

use App\Service\CallbackHandler\RedirectAction\CallbackActionInterface;
use Symfony\Component\HttpFoundation\Request;

interface CallbackSessionStoreInterface
{
    public function initWithRequestData(Request $request): void;

    public function clearSessionState(): void;

    public function getAction(): CallbackActionInterface;
}
