<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Controller\Gui\Service;

use App\ExternalService\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use App\User\Domain\UserRole;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ShowServiceListAction extends AbstractController
{
    private ExternalServiceRepository $serviceRepository;

    public function __construct(ExternalServiceRepository $serviceRepository)
    {
        $this->serviceRepository = $serviceRepository;
    }

    #[IsGranted(UserRole::ROLE_ADMIN)]
    #[Route('/dashboard/services', name: 'app.dashboard.service.show_services_list')]
    public function __invoke(): Response
    {
        $services = $this->serviceRepository->findAll();

        return $this->render('domain/dashboard/services/list.html.twig', ['services' => $services]);
    }
}
