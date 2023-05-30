<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Settings;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ShowServiceManagersSettingsAction extends AbstractController
{
    #[Route(
        '{_locale}/service/{service}/settings/managers',
        name: 'app.service.manager-settings',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Service $service): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        return $this->render('pages/service/settings/managers.html.twig', ['service' => $service]);
    }
}
