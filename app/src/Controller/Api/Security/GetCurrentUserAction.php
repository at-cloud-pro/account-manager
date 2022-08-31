<?php

declare(strict_types=1);

namespace App\Controller\Api\Security;

use App\Controller\Api\Security\Response\CurrentUserData;
use App\Entity\User;
use Nelmio\ApiDocBundle\Annotation\Model;
use Nelmio\ApiDocBundle\Annotation\Security;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

final class GetCurrentUserAction extends AbstractController
{
    /**
     * Receive information about current user basing on JWT token.
     */
    #[Route('/api/security/me', name: 'api_security_me', methods: ['GET'])]
    #[OA\Response(
        response: 200,
        description: 'Successful response',
        content: new OA\JsonContent(ref: new Model(type: CurrentUserData::class))
    )]
    #[OA\Response(
        response: 401,
        description: 'Token is not set or is expired.',
        content: null
    )]
    #[OA\Tag(name: 'Security')]
    #[Security(name: 'Bearer')]
    public function __invoke(): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            throw $this->createNotFoundException();
        }

        $payload = CurrentUserData::fromUser($user);

        return $this->json($payload);
    }
}
