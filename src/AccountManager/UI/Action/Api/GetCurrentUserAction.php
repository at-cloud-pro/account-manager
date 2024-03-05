<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Action\Api;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\UI\Action\Api\Response\CurrentUserData;
use App\AccountManager\UI\Action\Api\Response\UserIdentifier;
use App\Common\UI\Response\SimpleGenericResponse;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceRole;
use App\ServiceManager\Infrastructure\Doctrine\Repository\ProfileRepository;
use Nelmio\ApiDocBundle\Annotation\Model;
use Nelmio\ApiDocBundle\Annotation\Security;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GetCurrentUserAction extends AbstractController
{
    private ProfileRepository $profileRepository;
    private ServiceStoreInterface $serviceStore;

    public function __construct(ProfileRepository $profileRepository, ServiceStoreInterface $externalServiceStore)
    {
        $this->profileRepository = $profileRepository;
        $this->serviceStore = $externalServiceStore;
    }

    /** Get current user */
    #[Route('/api/security/me', name: 'api.user.me', methods: ['GET'])]
    #[OA\Parameter(
        name: 'X-Sso-External-Service-Id',
        description: 'ID of a service requesting the data',
        in: 'header',
        required: true,
        schema: new OA\Schema(type: 'string', format: 'uuid')
    )]
    #[OA\Response(
        response: 200,
        description: 'Successful response with current user data',
        content: new OA\JsonContent(ref: new Model(type: CurrentUserData::class))
    )]
    #[OA\Response(
        response: 400,
        description: 'Most probably service identifier is not set, check the `details` key',
        content: new OA\JsonContent(ref: new Model(type: SimpleGenericResponse::class))
    )]
    #[OA\Response(
        response: 401,
        description: 'Token is not set or is expired.',
        content: null
    )]
    #[OA\Response(
        response: 403,
        description: 'User did not created the profile, redirect him to the SSO',
        content: new OA\JsonContent(ref: new Model(type: SimpleGenericResponse::class))
    )]
    #[OA\Response(
        response: 404,
        description: 'Service was not found by the identifier provided in header',
        content: new OA\JsonContent(ref: new Model(type: SimpleGenericResponse::class))
    )]
    #[OA\Tag(name: 'Security')]
    #[Security(name: 'Bearer')]
    public function __invoke(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $this->getUser();

        $serviceId = $request->headers->get('X-Sso-External-Service-Id');
        $service = $this->serviceStore->find($serviceId);

        $profile = $this->profileRepository->findOneBy([
            'user' => $user,
            'service' => $service,
        ]);

        if (null === $profile) {
            $response = new SimpleGenericResponse(
                Response::HTTP_FORBIDDEN,
                'This user never logged in to your application.'
            );

            return $this->json($response, Response::HTTP_FORBIDDEN);
        }

        $roles = array_map(
            fn (ServiceRole $role) => $role->getApiValue()->value,
            $profile->getRoles()->toArray()
        );
        $identifier = new UserIdentifier($profile->getIdentifierType(), $profile->getIdentifierValue());
        $payload = new CurrentUserData($user->getName(), $identifier, $roles);

        return $this->json($payload);
    }
}
