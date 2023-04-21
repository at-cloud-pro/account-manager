<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Controller\Gui\Service;

use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\ExternalService\UI\Form\ChangeServiceOwner\ChangeServiceOwnerType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

final class ShowServiceAction extends AbstractController
{
    private ExternalServiceStoreInterface $externalServiceStore;

    public function __construct(ExternalServiceStoreInterface $externalServiceStore)
    {
        $this->externalServiceStore = $externalServiceStore;
    }

    #[Route('/dashboard/services/{serviceId}', name: 'app.service.details')]
    public function __invoke(Uuid $serviceId): Response
    {
        $service = $this->externalServiceStore->find($serviceId);

        $this->denyAccessUnlessGranted('show', $service);

        if (null === $service) {
            return $this->redirectToRoute('app.service.list');
        }

        return $this->render('domain/dashboard/services/details.html.twig', ['service' => $service]);
    }
}
