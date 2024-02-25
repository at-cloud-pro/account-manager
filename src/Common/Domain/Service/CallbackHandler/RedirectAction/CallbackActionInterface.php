<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\CallbackHandler\RedirectAction;

interface CallbackActionInterface
{
    public function getRedirectRoute(): string;
}
