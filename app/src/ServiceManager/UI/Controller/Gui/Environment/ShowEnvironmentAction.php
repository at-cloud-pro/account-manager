<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Environment;

use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceEnvironment;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ShowEnvironmentAction extends AbstractController
{
    #[Route(
        '{_locale}/service/{service}/environment/{environment}',
        name: 'app.service.show-environment',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Service $service, ServiceEnvironment $environment): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        return $this->render('pages/service/environment/overview.html.twig', [
            'service' => $service,
            'environment' => $environment,
        ]);
    }
}
