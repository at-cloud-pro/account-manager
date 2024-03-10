<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Action\Gui\Profile;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Domain\Service\CallbackHandler\CallbackSessionStoreInterface;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Profile;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;
use App\ServiceManager\Infrastructure\Doctrine\Repository\ProfileRepository;
use App\ServiceManager\UI\Form\CreateProfileType;
use App\ServiceManager\UI\Form\Data\CreateProfileData;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

final class CreateProfileAction extends AbstractController
{
    private ProfileRepository $profileRepository;
    private CallbackSessionStoreInterface $callbackSessionStore;

    public function __construct(ProfileRepository $profileRepository, CallbackSessionStoreInterface $callbackSessionStore)
    {
        $this->profileRepository = $profileRepository;
        $this->callbackSessionStore = $callbackSessionStore;
    }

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

        /** @var User $user */
        $user = $this->getUser();

        /** @var Service $service */
        $service = $this->callbackSessionStore->getService();

        $identifierType = $formData->type;
        $identifierValue = 'id' === $identifierType ? Uuid::v4()->toRfc4122() : $user->getEmail()->toString();

        $profile = new Profile(Uuid::v4(), $user, $service, $identifierType, $identifierValue, new \DateTimeImmutable());

        $defaultRoles = $service->getDefaultRoles();

        foreach ($defaultRoles as $role) {
            $profile->assignRole($role);
        }

        $this->profileRepository->add($profile, true);

        return $this->redirectToRoute('app.callback.redirect_to_external_service');
    }
}
