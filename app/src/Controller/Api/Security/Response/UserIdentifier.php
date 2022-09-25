<?php

declare(strict_types=1);

namespace App\Controller\Api\Security\Response;

use OpenApi\Attributes as OA;

final class UserIdentifier
{
    #[OA\Property(description: '"email" or "id" depending on user choice')]
    public readonly string $type;

    #[OA\Property(description: 'Email or UID, depending on user choice - validate with type field above')]
    public readonly string $value;

    public function __construct(string $type, string $value)
    {
        $this->type = $type;
        $this->value = $value;
    }
}
