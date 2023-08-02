<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Controller\Api\Response;

use OpenApi\Attributes as OA;

final readonly class CurrentUserData
{
    #[OA\Property(description: 'User\'s name and surname', type: 'string')]
    public readonly string $name;

    public readonly UserIdentifier $identifier;

    public function __construct(string $name, UserIdentifier $identifier)
    {
        $this->name = $name;
        $this->identifier = $identifier;
    }
}
