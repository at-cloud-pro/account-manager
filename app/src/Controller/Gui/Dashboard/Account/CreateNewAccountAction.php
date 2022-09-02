<?php

declare(strict_types=1);

namespace App\Controller\Gui\Dashboard\Account;

use App\Entity\User;
use App\Form\CreateAccount\CreateAccountFormData;
use App\Form\CreateAccount\CreateAccountFormType;
use App\Repository\UserRepository;
use App\Service\UserFactory\UserFactoryInterface;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Uid\Uuid;

final class CreateNewAccountAction extends AbstractController
{
    private UserRepository $userRepository;
    private UserFactoryInterface $userFactory;

    public function __construct(UserRepository $userRepository, UserFactoryInterface $userFactory)
    {
        $this->userRepository = $userRepository;
        $this->userFactory = $userFactory;
    }

    #[IsGranted(User::ROLE_ADMIN)]
    #[Route('/dashboard/accounts/create', name: 'app.dashboard.create_new_account')]
    public function __invoke(Request $request): Response
    {
        $form = $this->createForm(CreateAccountFormType::class, new CreateAccountFormData());
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->renderForm('domain/dashboard/account/create_new_form.html.twig', ['form' => $form]);
        }

        /** @var CreateAccountFormData $formData */
        $formData = $form->getData();

        $user = $this->userFactory->createNew(
            Uuid::v4(),
            $formData->name,
            $formData->email,
            $formData->password,
            $formData->privileges
        );

        $this->userRepository->add($user, true);

        return $this->redirectToRoute('app.dashboard.show_account_list');
    }
}
