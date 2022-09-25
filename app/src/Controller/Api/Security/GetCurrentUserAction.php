<?php

declare(strict_types=1);

namespace App\Controller\Api\Security;

use App\Controller\Api\RestApiResponse\SimpleGenericResponse;
use App\Controller\Api\Security\Response\CurrentUserData;
use App\Controller\Api\Security\Response\UserIdentifier;
use App\Entity\User;
use App\Repository\ExternalServiceRepository;
use App\Repository\ProfileRepository;
use Nelmio\ApiDocBundle\Annotation\Model;
use Nelmio\ApiDocBundle\Annotation\Security;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class GetCurrentUserAction extends AbstractController
{
    private ProfileRepository $profileRepository;
    private ExternalServiceRepository $externalServiceRepository;

    public function __construct(ProfileRepository $profileRepository, ExternalServiceRepository $externalServiceRepository)
    {
        $this->profileRepository = $profileRepository;
        $this->externalServiceRepository = $externalServiceRepository;
    }

    /**
     * Receive information about current user basing on JWT token.
     */
    #[Route('/api/security/me', name: 'api_security_me', methods: ['GET'])]
    #[OA\Parameter(
        name: 'X-Sso-External-Service-Id',
        description: 'ID of a service requesting the data',
        in: 'header',
        required: true,
        schema: new OA\Schema( type: 'string', format: 'uuid')
    )]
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
    #[OA\Response(
        response: 403,
        description: 'You did not sent correct header or user never logged in to your service',
        content: null
    )]
    #[OA\Tag(name: 'Security')]
    #[Security(name: 'Bearer')]
    public function __invoke(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();

        $externalServiceId = $request->headers->get('X-Sso-External-Service-Id');

        $service = $this->externalServiceRepository->find($externalServiceId);

        $profile = $this->profileRepository->findOneBy([
            'user' => $user,
            'externalService' => $service,
        ]);

        if (null === $profile) {
            throw $this->createAccessDeniedException('This user never logged in to your application.');
        }

        $identifier = new UserIdentifier($profile->getIdentifierType(), $profile->getIdentifierValue());
        $payload = new CurrentUserData($user->getName(), $identifier);

        return $this->json($payload);
    }

    private function noHeaderSet(): JsonResponse
    {
        $response = new SimpleGenericResponse(Response::HTTP_FORBIDDEN, 'No service ID provided in header.');

        return $this->json($response, Response::HTTP_FORBIDDEN);
    }
}
