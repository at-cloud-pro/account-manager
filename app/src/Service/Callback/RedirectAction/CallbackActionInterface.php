<?php

declare(strict_types=1);

namespace App\Service\Callback\RedirectAction;

interface CallbackActionInterface
{
    public function getRedirectRoute(): string;
}
