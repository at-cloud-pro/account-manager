<?php

declare(strict_types=1);

namespace App\Common\Domain\Service\CallbackHandler\Exception;

abstract class AbstractCallbackHandlerException extends \RuntimeException
{
    abstract public function getErrorKey(): string;
}
