<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui;

use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\IsGranted;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ListAccountsAction extends AbstractController
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    #[IsGranted(UserRole::ROLE_ADMIN)]
    #[Route('/dashboard/accounts', name: 'app.account.list')]
    public function __invoke(): Response
    {
        $accounts = $this->userRepository->findAll();

        return $this->render('domain/dashboard/account/list.html.twig', ['accounts' => $accounts]);
    }
}
