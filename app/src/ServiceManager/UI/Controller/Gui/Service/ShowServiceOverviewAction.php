<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Service;

use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class ShowServiceOverviewAction extends AbstractController
{
    private ServiceStoreInterface $externalServiceStore;

    public function __construct(ServiceStoreInterface $externalServiceStore)
    {
        $this->externalServiceStore = $externalServiceStore;
    }

    #[Route(
        '{_locale}/service/{serviceId}',
        name: 'app.service.view',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Uuid $serviceId): Response
    {
        $service = $this->externalServiceStore->find($serviceId);

        if (null === $service) {
            return $this->redirectToRoute('app.service.list');
        }

        $this->denyAccessUnlessGranted('show', $service);

        return $this->render('pages/service/overview.html.twig', ['service' => $service]);
    }
}
