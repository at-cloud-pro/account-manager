<?php

declare(strict_types=1);

namespace App\ExternalService\UI\Controller\Gui\Service;

use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\ExternalService\Application\Command\ChangeServiceOwner\ChangeServiceOwnerCommand;
use App\ExternalService\Domain\Store\ExternalServiceStoreInterface;
use App\ExternalService\UI\Form\ChangeServiceOwner\ChangeServiceOwnerData;
use App\ExternalService\UI\Form\ChangeServiceOwner\ChangeServiceOwnerType;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

final class ChangeServiceOwnerAction extends AbstractCommandBusAwareController
{
    private ExternalServiceStoreInterface $externalServiceStore;
    private UserRepository $userRepository;

    public function __construct(ExternalServiceStoreInterface $externalServiceStore, UserRepository $userRepository)
    {
        $this->externalServiceStore = $externalServiceStore;
        $this->userRepository = $userRepository;
    }

    #[Route('/service/{serviceId}/change-owner', name: 'app.service.change_owner')]
    public function __invoke(Request $request, Uuid $serviceId): Response
    {
        $service = $this->externalServiceStore->get($serviceId);
        $this->denyAccessUnlessGranted('change_owner', $service);

        $form = $this->createForm(ChangeServiceOwnerType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('domain/dashboard/services/change_service_owner.html.twig', [
                'service' => $service,
                'form' => $form->createView(),
            ]);
        }

        /** @var ChangeServiceOwnerData $formData */
        $formData = $form->getData();

        $newServiceOwner = $this->userRepository->findOneBy(['email' => $formData->newUserEmailAddress]);

        if (null === $newServiceOwner) {
            return $this->redirectToRoute('app.service.overview', ['serviceId' => $service->getId()]);
        }

        /** @var User $currentServiceOwner */
        $currentServiceOwner = $service->getOwner();

        $changeServiceOwnerCommand = new ChangeServiceOwnerCommand(
            $service->getId(),
            $currentServiceOwner->getId(),
            $newServiceOwner->getId()
        );
        $this->do($changeServiceOwnerCommand);

        return $this->redirectToRoute('app.service.overview', ['serviceId' => $service->getId()]);
    }
}
