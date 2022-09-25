<?php

declare(strict_types=1);

namespace App\Controller\Api\RestApiResponse;

use Symfony\Component\HttpFoundation\Response;

final class SimpleGenericResponse
{
    public readonly int $code;
    public readonly string $message;
    public readonly string $details;

    public function __construct(int $code, string $details)
    {
        $this->code = $code;
        $this->message = Response::$statusTexts[$code];
        $this->details = $details;
    }
}
