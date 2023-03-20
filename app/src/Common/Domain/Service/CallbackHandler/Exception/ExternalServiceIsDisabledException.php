<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\CallbackHandler\Exception;

final class ExternalServiceIsDisabledException extends AbstractCallbackHandlerException
{
    public function getErrorKey(): string
    {
        return 'external-service-disabled';
    }
}
