<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Profile;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Domain\Service\CallbackHandler\CallbackSessionStoreInterface;
use App\Common\UI\Action\AbstractCommandBusAwareAction;
use App\ServiceManager\Application\Command\CreateProfileCommand;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\UI\Form\CreateProfileType;
use App\ServiceManager\UI\Form\Data\CreateProfileData;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

/** @method User getUser() */
final class CreateProfileAction extends AbstractCommandBusAwareAction
{
    public function __construct(private readonly CallbackSessionStoreInterface $callbackSessionStore) {}

    #[IsGranted('ROLE_USER')]
    #[Route(
        '/{_locale}/profile/create',
        name: 'app.profile.create',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request): Response
    {
        $form = $this->createForm(CreateProfileType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/profile/forms/create_profile.html.twig', [
                'form' => $form->createView(),
            ]);
        }

        /** @var CreateProfileData $formData */
        $formData = $form->getData();

        $user = $this->getUser();

        /** @var Service $service */
        $service = $this->callbackSessionStore->getService();

        $command = new CreateProfileCommand(
            Uuid::v4(),
            $service->getId(),
            $user->getId(),
            $formData->type
        );
        $this->do($command);

        return $this->redirectToRoute('app.callback.redirect_to_external_service');
    }
}
