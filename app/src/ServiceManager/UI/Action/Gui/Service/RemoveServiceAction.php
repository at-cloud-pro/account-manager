<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Service;

use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Repository\ProfileRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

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
