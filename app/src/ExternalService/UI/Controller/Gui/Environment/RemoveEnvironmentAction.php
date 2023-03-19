<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Controller\Gui\Environment;

use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceEnvironmentRepository;
use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use App\User\Domain\UserRole;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class RemoveEnvironmentAction extends AbstractController
{
    private ExternalServiceRepository $serviceRepository;
    private ExternalServiceEnvironmentRepository $serviceEnvironmentRepository;

    public function __construct(ExternalServiceRepository $serviceRepository, ExternalServiceEnvironmentRepository $serviceEnvironmentRepository)
    {
        $this->serviceRepository = $serviceRepository;
        $this->serviceEnvironmentRepository = $serviceEnvironmentRepository;
    }

    #[IsGranted(UserRole::ROLE_ADMIN)]
    #[Route('/dashboard/services/{serviceId}/remove_environment/{environmentId}', name: 'app.dashboard.service.remove_environment')]
    public function __invoke(Request $request, Uuid $serviceId, Uuid $environmentId): Response
    {
        $service = $this->serviceRepository->find($serviceId);
        $environment = $this->serviceEnvironmentRepository->find($environmentId);

        // in case request is outdated and for example someone removed service or environment right before
        if (null === $service || null === $environment) {
            return $this->redirectToRoute('app.dashboard.service.show_services_list');
        }

        $service->removeEnvironment($environment);
        $this->serviceRepository->add($service, true);

        return $this->redirectToRoute('app.dashboard.service.show_service_details', ['serviceId' => $serviceId]);
    }
}
