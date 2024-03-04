<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\CallbackHandler\Exception;

final class CallbackParamsNotFoundException extends AbstractCallbackHandlerException
{
    public function getErrorKey(): string
    {
        return 'no-callback-params';
    }
}
