<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Service;

use App\Profile\Infrastructure\Doctrine\Repository\ProfileRepository;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\User\Domain\UserRole;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class RemoveServiceAction extends AbstractController
{
    private readonly ServiceStoreInterface $externalServiceStore;
    private readonly ProfileRepository $profileRepository;

    public function __construct(ServiceStoreInterface $externalServiceStore, ProfileRepository $profileRepository)
    {
        $this->externalServiceStore = $externalServiceStore;
        $this->profileRepository = $profileRepository;
    }

    #[IsGranted(UserRole::ROLE_ADMIN)]
    #[Route(
        '/{_locale}/service/{serviceId}/remove',
        name: 'app.service.remove',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Uuid $serviceId): Response
    {
        $service = $this->externalServiceStore->find($serviceId);

        // in case request is outdated and for example someone removed service or environment right before
        if (null === $service) {
            return $this->redirectToRoute('app.service.list');
        }

        $profiles = $this->profileRepository->findBy(['externalService' => $service]);

        foreach ($profiles as $i => $profile) {
            $this->profileRepository->remove($profile, $i + 1 === count($profiles));
        }

        $this->externalServiceStore->remove($service, true);

        return $this->redirectToRoute('app.service.list');
    }
}
