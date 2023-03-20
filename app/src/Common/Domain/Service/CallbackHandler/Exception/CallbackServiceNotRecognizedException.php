<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\CallbackHandler\Exception;

final class CallbackServiceNotRecognizedException extends AbstractCallbackHandlerException
{
    public function getErrorKey(): string
    {
        return 'service-not-recognized';
    }
}
