<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Controller\Gui\Settings\RegionAndLanguage;

use App\AccountManager\Application\Command\ChangeLocalizationSettings\ChangeLocalizationSettingsCommand;
use App\AccountManager\Domain\UserAppLanguage;
use App\AccountManager\Domain\UserCountry;
use App\AccountManager\Domain\UserRole;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\UI\Form\ChangeLocalizationSettings\ChangeLocalizationSettingsData;
use App\AccountManager\UI\Form\ChangeLocalizationSettings\ChangeLocalizationSettingsType;
use App\Common\UI\Controller\AbstractCommandBusAwareController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ChangeLocalizationSettingsAction extends AbstractCommandBusAwareController
{
    #[Route(
        '{_locale}/account/{account}/settings/language-and-region/change-localization',
        name: 'app.account.change-localization-settings',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    #[IsGranted(UserRole::ROLE_USER)]
    public function __invoke(Request $request, User $account): Response
    {
        $this->denyAccessUnlessGranted('account.change_localization_settings', $account);

        $initialFormData = ChangeLocalizationSettingsData::fromUser($account);
        $form = $this->createForm(ChangeLocalizationSettingsType::class, $initialFormData);

        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/account/forms/change_localization_settings.html.twig', [
                'account' => $account,
                'form' => $form->createView(),
            ]);
        }

        /** @var ChangeLocalizationSettingsData $formData */
        $formData = $form->getData();

        $command = new ChangeLocalizationSettingsCommand(
            $account->getId(),
            UserCountry::from($formData->country),
            UserAppLanguage::from($formData->language),
        );
        $this->do($command);

        return $this->redirectToRoute('app.account.language-and-region-settings', [
            '_locale' => $formData->language,
            'account' => $account->getId(),
        ]);
    }
}
