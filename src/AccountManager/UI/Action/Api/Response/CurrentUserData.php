<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Action\Api\Response;

use OpenApi\Attributes as OA;

final readonly class CurrentUserData
{
    #[OA\Property(
        description: 'User\'s name and surname',
        type: 'string',
        example: 'John Doe'
    )]
    public string $name;

    public UserIdentifier $identifier;

    /** @var string[] */
    #[OA\Property(
        description: 'User roles assigned by service manager',
        type: 'array',
        items: new OA\Items(type: 'string'),
        example: ['ROLE_PUBLISHER', 'ROLE_ARTICLE_EDITOR']
    )]
    public array $roles;

    /** @param string[] $roles */
    public function __construct(string $name, UserIdentifier $identifier, array $roles = [])
    {
        $this->name = $name;
        $this->identifier = $identifier;
        $this->roles = $roles;
    }
}
