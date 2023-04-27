<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Controller\Gui\Environment;

use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceEnvironmentRepository;
use App\User\Domain\UserRole;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class ShowEnvironmentAction extends AbstractController
{
    private ExternalServiceStoreInterface $serviceRepository;
    private ExternalServiceEnvironmentRepository $serviceEnvironmentRepository;

    public function __construct(ExternalServiceStoreInterface $externalServiceStore, ExternalServiceEnvironmentRepository $serviceEnvironmentRepository)
    {
        $this->serviceRepository = $externalServiceStore;
        $this->serviceEnvironmentRepository = $serviceEnvironmentRepository;
    }

    #[IsGranted(UserRole::ROLE_ADMIN)]
    #[Route('/service/{serviceId}/environment/{environmentId}', name: 'app.service.environment_details')]
    public function __invoke(Request $request, Uuid $serviceId, Uuid $environmentId): Response
    {
        $service = $this->serviceRepository->find($serviceId);
        $environment = $this->serviceEnvironmentRepository->find($environmentId);

        // in case request is outdated and for example someone removed service or environment right before
        if (null === $service || null === $environment) {
            return $this->redirectToRoute('app.service.list');
        }

        return $this->render('domain/service/environment/environment_details.html.twig', [
            'service' => $service,
            'environment' => $environment
        ]);
    }
}
