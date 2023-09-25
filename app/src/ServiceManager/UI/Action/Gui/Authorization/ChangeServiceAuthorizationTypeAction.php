<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Authorization;

use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\ServiceManager\Application\Command\ChangeServiceAuthorizationTypeCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\UI\Form\ChangeServiceAuthorizationTypeType;
use App\ServiceManager\UI\Form\Data\ChangeServiceAuthorizationTypeData;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ChangeServiceAuthorizationTypeAction extends AbstractCommandBusAwareAction
{
    #[Route(
        '/{_locale}/service/{service}/authorization/change-authorization-type',
        name: 'app.service.change-service-authorization-type',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Service $service): Response
    {
        $this->denyAccessUnlessGranted('view', $service);

        $initialData = new ChangeServiceAuthorizationTypeData(
            $service->getAuthorizationStrategy()->getType()
        );
        $form = $this->createForm(ChangeServiceAuthorizationTypeType::class, $initialData);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/service/forms/change_authorization_type.html.twig', [
                'form' => $form->createView(),
                'service' => $service,
            ]);
        }

        /** @var ChangeServiceAuthorizationTypeData $submittedFormData */
        $submittedFormData = $form->getData();
        $command = new ChangeServiceAuthorizationTypeCommand($service->getId(), $submittedFormData->type);
        $this->do($command);

        return $this->redirectToRoute('app.service.authorization', [
            'service' => $service->getId(),
        ]);
    }
}
