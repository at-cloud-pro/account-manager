<?php

declare(strict_types=1);

namespace App\Controller\Api\Security\Response;

use App\Entity\User;
use Nelmio\ApiDocBundle\Annotation\Model;
use OpenApi\Attributes as OA;
use Symfony\Component\Uid\Uuid;

final class CurrentUserData
{
    #[OA\Property(ref: '#/components/schemas/uuid', description: 'The unique identifier of the user')]
    public readonly Uuid $id;

    #[OA\Property(description: 'User\'s name and surname', type: 'string')]
    public readonly string $name;

    #[OA\Property(description: 'Verified email belonging to user', type: 'string', format: 'email')]
    public readonly string $email;

    public function __construct(Uuid $id, string $name, string $email)
    {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
    }

    public static function fromUser(User $user): self
    {
        return new self($user->getId(), $user->getName(), $user->getEmail());
    }
}
