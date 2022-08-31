<?php

declare(strict_types=1);

namespace App\Controller\Gui\Dashboard;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class AccountListAction extends AbstractController
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    #[Route('/dashboard/accounts', name: 'app_admin_account-list')]
    public function __invoke(): Response
    {
        $accounts = $this->userRepository->findAll();

        return $this->render('domain/dashboard/accounts.html.twig', ['accounts' => $accounts]);
    }
}
