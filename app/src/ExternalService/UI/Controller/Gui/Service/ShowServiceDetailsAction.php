<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Controller\Gui\Service;

use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\User\Domain\UserRole;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class ShowServiceDetailsAction extends AbstractController
{
    private ExternalServiceStoreInterface $externalServiceStore;

    public function __construct(ExternalServiceStoreInterface $externalServiceStore)
    {
        $this->externalServiceStore = $externalServiceStore;
    }

    #[IsGranted(UserRole::ROLE_ADMIN)]
    #[Route('/dashboard/services/{serviceId}', name: 'app.service.details')]
    public function __invoke(Uuid $serviceId): Response
    {
        $service = $this->externalServiceStore->find($serviceId);

        if (null === $service) {
            return $this->redirectToRoute('app.dashboard.service.show_services_list');
        }

        return $this->render('domain/dashboard/services/details.html.twig', ['service' => $service]);
    }
}
