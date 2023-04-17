<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui;

use App\Profile\Infrastructure\Doctrine\Repository\ProfileRepository;
use App\User\Domain\Store\UserStoreInterface;
use App\User\Domain\UserRole;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Uid\Uuid;

#[IsGranted(UserRole::ROLE_USER)]
final class ViewForeignAccountAction extends AbstractController
{
    private readonly UserRepository $userRepository;
    private readonly ProfileRepository $profileRepository;

    public function __construct(UserRepository $userRepository, ProfileRepository $profileRepository)
    {
        $this->userRepository = $userRepository;
        $this->profileRepository = $profileRepository;
    }

    #[Route('/dashboard/account/{userId}', name:'app.account.view_foreign_account')]
    public function __invoke(Uuid $userId): Response
    {
        $user = $this->userRepository->find($userId);

        if(!$user instanceof User) {
            return $this->redirectToRoute('app.account.view_my_account');
        }

        /** @var User $currentUser */
        $currentUser = $this->getUser();

        if($user->getId()->equals($currentUser->getId())) {
            return $this->redirectToRoute('app.account.view_my_account');
        }

        $profiles = $this->profileRepository->findBy(['user' => $user]);

        return $this->render('domain/dashboard/account/view_foreign_account.html.twig', [
            'account' => $user,
            'profiles' => $profiles
        ]);
    }
}
