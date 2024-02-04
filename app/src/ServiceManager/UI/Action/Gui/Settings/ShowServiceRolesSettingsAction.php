<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Settings;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ShowServiceRolesSettingsAction extends AbstractController
{
    #[Route(
        '{_locale}/service/{service}/settings/roles',
        name: 'app.service.roles-settings',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Service $service): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        return $this->render('pages/service/settings/roles.html.twig', ['service' => $service]);
    }
}
