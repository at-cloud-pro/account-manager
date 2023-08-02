<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Controller\Gui\Settings\RegionAndLanguage;

use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class LanguageAndRegionSettingsPageAction extends AbstractController
{
    #[Route(
        '{_locale}/account/{account}/settings/language-and-region',
        name: 'app.account.language-and-region-settings',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    #[IsGranted(UserRole::ROLE_USER)]
    public function __invoke(User $account): Response
    {
        return $this->render('pages/account/settings/language_and_region.html.twig', ['account' => $account]);
    }
}
