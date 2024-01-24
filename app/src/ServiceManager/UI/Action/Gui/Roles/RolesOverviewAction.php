<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Roles;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class RolesOverviewAction extends AbstractController
{
    #[Route(
        '/{_locale}/service/{service}/roles',
        name: 'app.service.roles',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    #[IsGranted('ROLE_USER')]
    public function __invoke(Service $service): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        return $this->render('pages/service/roles/overview.html.twig', [
            'service' => $service,
        ]);
    }
}
