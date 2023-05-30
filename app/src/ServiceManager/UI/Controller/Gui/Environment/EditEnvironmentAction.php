<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Controller\Gui\Environment;

use App\ServiceManager\Infrastructure\Doctrine\Repository\ServiceEnvironmentRepository;
use App\ServiceManager\UI\Form\EditEnvironment\EditEnvironmentData;
use App\ServiceManager\UI\Form\EditEnvironment\EditEnvironmentType;
use App\User\Domain\UserRole;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class EditEnvironmentAction extends AbstractController
{
    private ServiceEnvironmentRepository $serviceEnvironmentRepository;

    public function __construct(ServiceEnvironmentRepository $serviceEnvironmentRepository)
    {
        $this->serviceEnvironmentRepository = $serviceEnvironmentRepository;
    }

    #[Route(
        '{_locale}/service/{serviceId}/environment/{environmentId}/edit',
        name: 'app.service.edit-environment',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request, Uuid $serviceId, Uuid $environmentId): Response
    {
        $environment = $this->serviceEnvironmentRepository->find($environmentId);
        $service = $environment?->getService();
        $this->denyAccessUnlessGranted('view', $service);

        if (null === $environment || null === $service) {
            return $this->redirectToRoute('app.service.list');
        }

        $initialData = new EditEnvironmentData($environment, $service);
        $form = $this->createForm(EditEnvironmentType::class, $initialData);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/service/forms/edit_environment.html.twig', [
                'service' => $service,
                'form' => $form->createView(),
            ]);
        }

        /** @var EditEnvironmentData $formData */
        $formData = $form->getData();

        $environment->setName($formData->name);
        $environment->setHost($formData->host);
        $environment->setUrl($formData->url);

        $this->serviceEnvironmentRepository->add($environment, true);

        return $this->redirectToRoute('app.service.view', ['serviceId' => $serviceId]);
    }
}
