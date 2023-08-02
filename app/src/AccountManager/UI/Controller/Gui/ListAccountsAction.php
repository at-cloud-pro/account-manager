<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Controller\Gui;

use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Repository\UserRepository;
use App\Common\UI\Request\Pagination;
use App\Common\UI\Request\Paginator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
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
    public function __invoke(Request $request): Response
    {
        $pagination = Pagination::fromRequest($request);

        $accounts = $this->userRepository->getAllPaginated($pagination);
        $total = $this->userRepository->getTotal();

        $paginator = Paginator::create($pagination->page, $total, $pagination->amount);

        return $this->render('pages/account/list.html.twig', [
            'accounts' => $accounts,
            'pagination' => $pagination,
            'paginator' => $paginator,
        ]);
    }
}
