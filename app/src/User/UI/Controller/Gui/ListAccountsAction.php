<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui;

use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ListAccountsAction extends AbstractController
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    #[IsGranted(UserRole::ROLE_ADMIN)]
    #[Route(
        '/{_locale}/accounts',
        name: 'app.account.list',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(): Response
    {
        $accounts = $this->userRepository->findAll();

        return $this->render('pages/account/list.html.twig', ['accounts' => $accounts]);
    }
}
