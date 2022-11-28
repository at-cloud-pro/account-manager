<?php

declare(strict_types=1);

namespace App\Common\UI\Controller\Gui\Dashboard\Service;

use App\Common\Infrastructure\Doctrine\Repository\ExternalServiceRepository;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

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
