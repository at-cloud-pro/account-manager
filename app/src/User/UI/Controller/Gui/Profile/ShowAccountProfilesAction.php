<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui\Profile;

use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class ShowAccountProfilesAction extends AbstractController
{
    #[Route(
        '{_locale}/account/{account}/profiles',
        name: 'app.account.profiles',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(User $account): Response
    {
        $this->denyAccessUnlessGranted('account.view', $account);

        return $this->render('pages/account/profile/profiles.html.twig', ['account' => $account]);
    }
}
