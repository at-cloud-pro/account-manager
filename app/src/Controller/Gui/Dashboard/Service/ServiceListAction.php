<?php

declare(strict_types=1);

namespace App\Controller\Gui\Dashboard\Service;

use App\Repository\ServiceRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ServiceListAction extends AbstractController
{
    private ServiceRepositoryInterface $serviceRepository;

    public function __construct(ServiceRepositoryInterface $serviceRepository)
    {
        $this->serviceRepository = $serviceRepository;
    }

    #[Route('/dashboard/services', name: 'app_dashboard_service-list')]
    public function __invoke(): Response
    {
        $services = $this->serviceRepository->findAll();

        return $this->render('domain/dashboard/services/list.html.twig', ['services' => $services]);
    }
}
