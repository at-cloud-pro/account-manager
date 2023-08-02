<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Controller\Api;

use App\Common\UI\Response\SimpleGenericResponse;
use Nelmio\ApiDocBundle\Annotation\Model;
use Nelmio\ApiDocBundle\Annotation\Security;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class CheckJwtTokenAction extends AbstractController
{
    /** Check JWT token validity */
    #[Route('/api/security/check-token', name: 'api.user.check-token', methods: ['GET'])]
    #[OA\Parameter(
        name: 'X-Sso-External-Service-Id',
        description: 'ID of a service requesting the data',
        in: 'header',
        required: true,
        schema: new OA\Schema(type: 'string', format: 'uuid')
    )]
    #[OA\Response(
        response: 204,
        description: 'Token works properly.',
        content: null
    )]
    #[OA\Response(
        response: 400,
        description: 'Most probably service identifier is not set, check the `details` key',
        content: new OA\JsonContent(ref: new Model(type: SimpleGenericResponse::class))
    )]
    #[OA\Response(
        response: 401,
        description: 'Token is not set or is expired',
        content: null
    )]
    #[OA\Tag(name: 'Security')]
    #[Security(name: 'Bearer')]
    public function __invoke(): JsonResponse
    {
        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
