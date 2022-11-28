<?php

declare(strict_types=1);

namespace App\Common\UI\Controller\Gui\Callback;

use App\Common\Domain\Service\CallbackHandler\CallbackSessionStoreInterface;
use App\Common\Infrastructure\Doctrine\Entity\Profile;
use App\Common\Infrastructure\Doctrine\Repository\ProfileRepository;
use App\Common\UI\Form\CreateProfile\CreateProfileType;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

final class GatherUserIdentifierTypeAction extends AbstractController
{
    private ProfileRepository $profileRepository;
    private CallbackSessionStoreInterface $callbackSessionStore;

    public function __construct(ProfileRepository $profileRepository, CallbackSessionStoreInterface $callbackSessionStore)
    {
        $this->profileRepository = $profileRepository;
        $this->callbackSessionStore = $callbackSessionStore;
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/gather_identifier_type', name: 'app.callback.gather_identifier_type')]
    public function __invoke(Request $request): Response
    {
        $form = $this->createForm(CreateProfileType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->renderForm('pages/gather_user_id_type/gather_user_id_type.html.twig', ['form' => $form]);
        }

        /** @var \App\Common\UI\Form\CreateProfile\CreateProfileData $formData */
        $formData = $form->getData();

        /** @var \App\User\Infrastructure\Doctrine\Entity\User\User $user */
        $user = $this->getUser();

        /** @var \App\Common\Infrastructure\Doctrine\Entity\ExternalService $externalService */
        $externalService = $this->callbackSessionStore->getService();

        $identifierType = $formData->type;
        $identifierValue = 'id' === $identifierType ? Uuid::v4()->toRfc4122() : $user->getEmail();

        $profile = new Profile($user, $externalService, $identifierType, $identifierValue);
        $this->profileRepository->add($profile, true);

        return $this->redirectToRoute('app.callback.redirect_to_external_service');
    }
}
