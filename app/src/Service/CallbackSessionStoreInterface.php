<?php

declare(strict_types=1);

namespace App\Service;

use Symfony\Component\HttpFoundation\Request;

interface CallbackSessionStoreInterface
{
    public function initWithRequestData(Request $request): void;

    public function getCallbackHost(): string|null;

    public function clear(): void;
}
