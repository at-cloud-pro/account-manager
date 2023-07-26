<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Environment;

use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Entity\ServiceEnvironment;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class RemoveEnvironmentAction extends AbstractController
{
    private ServiceStoreInterface $serviceStore;

    public function __construct(ServiceStoreInterface $serviceStore)
    {
        $this->serviceStore = $serviceStore;
    }

    #[Route(
        '{_locale}/service/{service}/environment/{environment}/remove',
        name: 'app.service.remove-environment',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Service $service, ServiceEnvironment $environment): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        $service->removeEnvironment($environment);
        $this->serviceStore->save($service, true);

        return $this->redirectToRoute('app.service.list-environments', ['service' => $service->getId()]);
    }
}
