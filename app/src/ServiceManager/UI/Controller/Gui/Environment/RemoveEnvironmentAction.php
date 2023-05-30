<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Environment;

use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Repository\ServiceEnvironmentRepository;
use App\User\Domain\UserRole;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class RemoveEnvironmentAction extends AbstractController
{
    private ServiceStoreInterface $serviceStore;
    private ServiceEnvironmentRepository $serviceEnvironmentRepository;

    public function __construct(ServiceStoreInterface $serviceStore, ServiceEnvironmentRepository $serviceEnvironmentRepository)
    {
        $this->serviceStore = $serviceStore;
        $this->serviceEnvironmentRepository = $serviceEnvironmentRepository;
    }

    #[Route(
        '{_locale}/service/{serviceId}/environment/{environmentId}/remove',
        name: 'app.service.remove-environment',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Uuid $serviceId, Uuid $environmentId): Response
    {
        $service = $this->serviceStore->find($serviceId);
        $this->denyAccessUnlessGranted('view', $service);
        $environment = $this->serviceEnvironmentRepository->find($environmentId);

        // in case request is outdated and for example someone removed service or environment right before
        if (null === $service || null === $environment) {
            return $this->redirectToRoute('app.service.list');
        }

        $service->removeEnvironment($environment);
        $this->serviceStore->save($service, true);

        return $this->redirectToRoute('app.service.view', ['serviceId' => $serviceId]);
    }
}
