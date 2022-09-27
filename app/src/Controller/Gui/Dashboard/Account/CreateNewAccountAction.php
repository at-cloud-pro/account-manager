<?php

declare(strict_types=1);

namespace App\Controller\Gui\Dashboard\Account;

use App\Entity\User;
use App\Events\UserWasCreated;
use App\Form\CreateAccountAsAdmin\CreateAccountData;
use App\Form\CreateAccountAsAdmin\CreateAccountType;
use App\Form\CreateProfile\CreateProfileData;
use App\Form\SignUpForm\SignUpFormData;
use App\Form\SignUpForm\SignUpFormType;
use App\Repository\UserRepository;
use App\Service\UserFactory\UserFactoryInterface;
use App\Service\UserFactory\UserRegistrationSource;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

final class CreateNewAccountAction extends AbstractController
{
    private UserRepository $userRepository;
    private UserFactoryInterface $userFactory;
    private EventDispatcherInterface $eventDispatcher;

    public function __construct(UserRepository $userRepository, UserFactoryInterface $userFactory, EventDispatcherInterface $eventDispatcher)
    {
        $this->userRepository = $userRepository;
        $this->userFactory = $userFactory;
        $this->eventDispatcher = $eventDispatcher;
    }

    #[IsGranted(User::ROLE_ADMIN)]
    #[Route('/dashboard/accounts/create', name: 'app.dashboard.create_new_account')]
    public function __invoke(Request $request): Response
    {
        $form = $this->createForm(CreateAccountType::class, new CreateProfileData());
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->renderForm('domain/dashboard/account/create_new_form.html.twig', ['form' => $form]);
        }

        /** @var CreateAccountData $formData */
        $formData = $form->getData();

        $user = $this->userFactory->createNew(
            Uuid::v4(),
            $formData->name,
            $formData->email,
            $formData->password,
            $formData->privileges,
            UserRegistrationSource::FROM_ADMIN_ADMISSION
        );

        $this->userRepository->add($user, true);

        $event = new UserWasCreated($user->getId(), $user->getName(), $user->getEmail(), $user->getCreatedAt());
        $this->eventDispatcher->dispatch($event, $event::class);

        return $this->redirectToRoute('app.dashboard.show_account_list');
    }
}
