<?php

declare(strict_types=1);

namespace App\Common\UI\Controller\Gui\Dashboard\Service;

use App\Common\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

final class RemoveServiceAction extends AbstractController
{
    private ExternalServiceRepository $serviceRepository;

    public function __construct(ExternalServiceRepository $serviceRepository)
    {
        $this->serviceRepository = $serviceRepository;
    }

    #[IsGranted(UserRole::ROLE_ADMIN)]
    #[Route('/dashboard/services/{serviceId}/remove', name: 'app.dashboard.service.remove_service')]
    public function __invoke(Request $request, Uuid $serviceId): Response
    {
        $service = $this->serviceRepository->find($serviceId);

        // in case request is outdated and for example someone removed service or environment right before
        if (null === $service) {
            return $this->redirectToRoute('app.dashboard.service.show_services_list');
        }

        $this->serviceRepository->remove($service, true);

        return $this->redirectToRoute('app.dashboard.service.show_services_list');
    }
}
