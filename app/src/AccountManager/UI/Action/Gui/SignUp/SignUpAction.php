<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Action\Gui\SignUp;

use App\AccountManager\Application\Event\UserWasCreatedEvent;
use App\AccountManager\Domain\Service\UserFactory\UserFactoryInterface;
use App\AccountManager\Domain\Service\UserFactory\UserRegistrationSource;
use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Repository\UserRepository;
use App\AccountManager\UI\Form\Data\SignUpFormData;
use App\AccountManager\UI\Form\SignUpFormType;
use Psr\EventDispatcher\EventDispatcherInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

final class SignUpAction extends AbstractController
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

    #[Route(
        '/{_locale}/sign_up',
        name: 'app.sign_up',
        requirements: ['_locale' => '%app.supported_locale%'],
        defaults: ['_locale' => 'en']
    )]
    public function __invoke(Request $request): Response
    {
        $form = $this->createForm(SignUpFormType::class);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/landing/sign_up.html.twig', ['form' => $form->createView()]);
        }

        /** @var SignUpFormData $formData */
        $formData = $form->getData();

        $id = Uuid::v4();
        $user = $this->userFactory->createNew(
            $id,
            $formData->name,
            $formData->email,
            $formData->password,
            [UserRole::User],
            UserRegistrationSource::FromSelfRegistration
        );

        $this->userRepository->add($user, true);

        $event = new UserWasCreatedEvent($id, $formData->name, $formData->email, $user->getCreatedAt());
        $this->eventDispatcher->dispatch($event);

        return $this->redirectToRoute('app.authorization.sign-in-form');
    }
}
