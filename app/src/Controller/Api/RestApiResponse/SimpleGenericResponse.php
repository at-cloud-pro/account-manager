<?php

declare(strict_types=1);

namespace App\Controller\Api\RestApiResponse;

use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response;

final class SimpleGenericResponse
{
    #[OA\Property(description: 'HTTP response code', type: 'integer', example: 204)]
    public readonly int $code;

    #[OA\Property(description: 'HTTP response message', type: 'string', example: 'No Content')]
    public readonly string $message;

    #[OA\Property(
        description: 'Detailed information what has happened and possibly why.',
        type: 'integer',
        example: 'User created successfully.'
    )]
    public readonly string $details;

    public function __construct(int $code, string $details)
    {
        $this->code = $code;
        $this->message = Response::$statusTexts[$code];
        $this->details = $details;
    }
}
