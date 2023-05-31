<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Settings;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ShowServiceGeneralSettingsAction extends AbstractController
{
    #[Route(
        '{_locale}/service/{service}/settings',
        name: 'app.service.settings',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    #[Route(
        '{_locale}/service/{service}/settings/general',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Service $service): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        return $this->render('pages/service/settings/general.html.twig', ['service' => $service]);
    }
}
