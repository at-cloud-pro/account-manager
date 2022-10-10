<?php

declare(strict_types=1);

namespace App\Common\UI\Controller\Gui\Dashboard\Account;

use App\User\Infrastructure\Doctrine\Entity\User;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ShowAccountListAction extends AbstractController
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    #[IsGranted(User::ROLE_ADMIN)]
    #[Route('/dashboard/accounts', name: 'app.dashboard.show_account_list')]
    public function __invoke(): Response
    {
        $accounts = $this->userRepository->findAll();

        return $this->render('domain/dashboard/account/list.html.twig', ['accounts' => $accounts]);
    }
}
