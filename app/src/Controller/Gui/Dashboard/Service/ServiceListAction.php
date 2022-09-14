<?php

declare(strict_types=1);

namespace App\Controller\Gui\Dashboard\Service;

use App\Entity\User;
use App\Repository\ServiceRepositoryInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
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

    #[IsGranted(User::ROLE_ADMIN)]
    #[Route('/dashboard/services', name: 'app.dashboard.service.show_services_list')]
    public function __invoke(): Response
    {
        $services = $this->serviceRepository->findAll();

        return $this->render('domain/dashboard/services/list.html.twig', ['services' => $services]);
    }
}
