<?php

namespace App\Service\Callback\RedirectAction;

interface CallbackActionInterface
{
    public function getRedirectRoute(): string;
}
