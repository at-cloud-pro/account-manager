<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Api;

use App\Common\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use App\Common\Infrastructure\Doctrine\Repository\ProfileRepository;
use App\Common\UI\Response\SimpleGenericResponse;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\UI\Controller\Api\Response\CurrentUserData;
use App\User\UI\Controller\Api\Response\UserIdentifier;
use Nelmio\ApiDocBundle\Annotation\Model;
use Nelmio\ApiDocBundle\Annotation\Security;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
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
        schema: new OA\Schema(type: 'string', format: 'uuid')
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
        description: 'Access denied error, see the `details` key for more detailed description.',
        content: new OA\JsonContent(ref: new Model(type: SimpleGenericResponse::class))
    )]
    #[OA\Tag(name: 'Security')]
    #[Security(name: 'Bearer')]
    public function __invoke(Request $request): JsonResponse
    {
        /** @var \App\User\Infrastructure\Doctrine\Entity\User\User $user */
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
}
