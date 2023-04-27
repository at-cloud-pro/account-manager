<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Controller\Gui\Settings;

use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

final class ShowServiceGeneralSettingsAction extends AbstractController
{
    private ExternalServiceStoreInterface $externalServiceStore;

    public function __construct(ExternalServiceStoreInterface $externalServiceStore)
    {
        $this->externalServiceStore = $externalServiceStore;
    }

    #[Route('/service/{serviceId}/settings', name: 'app.service.settings')]
    #[Route('/service/{serviceId}/settings/general')]
    public function __invoke(Uuid $serviceId): Response
    {
        $service = $this->externalServiceStore->find($serviceId);

        if (null === $service) {
            return $this->redirectToRoute('app.service.list');
        }

        $this->denyAccessUnlessGranted('show', $service);

        return $this->render('domain/service/settings/general_settings_view.html.twig', ['service' => $service]);
    }
}
