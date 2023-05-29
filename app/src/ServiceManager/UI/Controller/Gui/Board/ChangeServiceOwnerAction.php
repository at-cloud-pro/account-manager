<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Board;

use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\ServiceManager\Application\Command\ChangeServiceOwner\ChangeServiceOwnerCommand;
use App\ServiceManager\Domain\Store\ServiceStoreInterface;
use App\ServiceManager\UI\Form\ChangeServiceOwner\ChangeServiceOwnerData;
use App\ServiceManager\UI\Form\ChangeServiceOwner\ChangeServiceOwnerType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

final class ChangeServiceOwnerAction extends AbstractCommandBusAwareController
{
    private ServiceStoreInterface $serviceStore;

    public function __construct(ServiceStoreInterface $serviceStore)
    {
        $this->serviceStore = $serviceStore;
    }

    #[Route(
        '/{_locale}/service/{serviceId}/change-owner',
        name: 'app.service.change-owner',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Uuid $serviceId): Response
    {
        $service = $this->serviceStore->get($serviceId);
        $this->denyAccessUnlessGranted('change_owner', $service);

        $form = $this->createForm(
            ChangeServiceOwnerType::class,
            new ChangeServiceOwnerData(),
            ['service' => $service]
        );
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/service/forms/change_service_owner.html.twig', [
                'service' => $service,
                'form' => $form->createView(),
            ]);
        }

        /** @var ChangeServiceOwnerData $formData */
        $formData = $form->getData();

        $changeServiceOwnerCommand = new ChangeServiceOwnerCommand($formData->newOwner->getId());
        $this->do($changeServiceOwnerCommand);

        return $this->redirectToRoute('app.service.manager-settings', ['serviceId' => $service->getId()]);
    }
}
