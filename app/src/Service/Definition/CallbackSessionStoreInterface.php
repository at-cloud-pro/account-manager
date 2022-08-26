<?php

declare(strict_types=1);

namespace App\Service\Definition;

use Symfony\Component\HttpFoundation\Request;

interface CallbackSessionStoreInterface
{
    public function initWithRequestData(Request $request): void;

    public function getServiceCanonicalName(): string|null;

    public function clear(): void;
}
