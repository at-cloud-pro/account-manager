<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Controller\Gui\Service;

use App\ExternalService\Application\Query\ListExternalServicesQuery;
use App\ExternalService\Infrastructure\Doctrine\Entity\ExternalService;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ListServicesAction extends AbstractController
{
    #[Route('/service', name: 'app.service.list')]
    public function __invoke(ListExternalServicesQuery $query): Response
    {
        $this->denyAccessUnlessGranted('list', ExternalService::class);

        /** @var User $currentUser */
        $currentUser = $this->getUser();

        $services = $query($currentUser);

        return $this->render('domain/dashboard/services/list.html.twig', ['services' => $services]);
    }
}
