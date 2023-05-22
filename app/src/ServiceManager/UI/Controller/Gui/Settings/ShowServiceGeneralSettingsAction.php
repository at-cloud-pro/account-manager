<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Settings;

use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

final class ShowServiceGeneralSettingsAction extends AbstractController
{
    private ServiceStoreInterface $externalServiceStore;

    public function __construct(ServiceStoreInterface $externalServiceStore)
    {
        $this->externalServiceStore = $externalServiceStore;
    }

    #[Route(
        '{_locale}/service/{serviceId}/settings',
        name: 'app.service.settings',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    #[Route(
        '{_locale}/service/{serviceId}/settings/general',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Uuid $serviceId): Response
    {
        $service = $this->externalServiceStore->find($serviceId);

        if (null === $service) {
            return $this->redirectToRoute('app.service.list');
        }

        $this->denyAccessUnlessGranted('show', $service);

        return $this->render('pages/service/settings/general.html.twig', ['service' => $service]);
    }
}
