<?php

declare(strict_types=1);

namespace App\Common\UI\Controller\Gui\Dashboard\Account;

use App\User\Application\Event\UserWasCreated;
use App\User\Domain\Service\UserFactory\UserFactoryInterface;
use App\User\Domain\Service\UserFactory\UserRegistrationSource;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use App\User\UI\Form\CreateAccountAsAdmin\CreateAccountData;
use App\User\UI\Form\CreateAccountAsAdmin\CreateAccountType;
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

    #[IsGranted(UserRole::ROLE_ADMIN)]
    #[Route('/dashboard/accounts/create', name: 'app.dashboard.create_new_account')]
    public function __invoke(Request $request): Response
    {
        $form = $this->createForm(CreateAccountType::class, new CreateAccountData());
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->renderForm('domain/dashboard/account/create_new_form.html.twig', ['form' => $form]);
        }

        /** @var \App\User\UI\Form\CreateAccountAsAdmin\CreateAccountData $formData */
        $formData = $form->getData();
        $privileges = array_map(fn(string $roles) => UserRole::from($roles), $formData->privileges);

        $user = $this->userFactory->createNew(
            Uuid::v4(),
            $formData->name,
            $formData->email,
            $formData->password,
            $privileges,
            UserRegistrationSource::FROM_ADMIN_ADMISSION
        );

        $this->userRepository->add($user, true);

        $event = new UserWasCreated($user->getId(), $user->getName(), $user->getEmail(), $user->getCreatedAt());
        $this->eventDispatcher->dispatch($event, $event::class);

        return $this->redirectToRoute('app.account.list');
    }
}
