<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Controller\Gui\Service;

use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\User\Domain\UserRole;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class RemoveServiceAction extends AbstractController
{
    private readonly ExternalServiceStoreInterface $externalServiceStore;

    public function __construct(ExternalServiceStoreInterface $externalServiceStore)
    {
        $this->externalServiceStore = $externalServiceStore;
    }

    #[IsGranted(UserRole::ROLE_ADMIN)]
    #[Route('/dashboard/services/{serviceId}/remove', name: 'app.dashboard.service.remove_service')]
    public function __invoke(Request $request, Uuid $serviceId): Response
    {
        $service = $this->externalServiceStore->find($serviceId);

        // in case request is outdated and for example someone removed service or environment right before
        if (null === $service) {
            return $this->redirectToRoute('app.dashboard.service.show_services_list');
        }

        $this->externalServiceStore->remove($service, true);

        return $this->redirectToRoute('app.dashboard.service.show_services_list');
    }
}
