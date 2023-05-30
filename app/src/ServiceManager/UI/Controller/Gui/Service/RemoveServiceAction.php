<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Service;

use App\Profile\Infrastructure\Doctrine\Repository\ProfileRepository;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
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

    #[Route(
        '/{_locale}/service/{service}/remove',
        name: 'app.service.remove',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Service $service): Response
    {
        $this->denyAccessUnlessGranted('change_owner', $service);

        $profiles = $this->profileRepository->findBy(['service' => $service]);

        foreach ($profiles as $i => $profile) {
            $this->profileRepository->remove($profile, $profile === end($profiles));
        }

        $this->externalServiceStore->remove($service, true);

        return $this->redirectToRoute('app.service.list');
    }
}
