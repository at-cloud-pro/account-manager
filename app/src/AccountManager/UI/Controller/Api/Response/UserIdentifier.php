<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Controller\Api\Response;

use OpenApi\Attributes as OA;

final readonly class UserIdentifier
{
    #[OA\Property(description: 'User identifier type depending on user choice', enum: ['email', 'id'])]
    public readonly string $type;

    #[OA\Property(description: 'Email or UID, depending on user choice - validate with type field above')]
    public readonly string $value;

    public function __construct(string $type, string $value)
    {
        $this->type = $type;
        $this->value = $value;
    }
}
