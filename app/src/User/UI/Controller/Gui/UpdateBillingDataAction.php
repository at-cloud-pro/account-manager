<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui;

use App\Common\UI\Controller\AbstractCommandBusAwareController;
use App\User\Application\Command\UpdateBillingData\UpdateBillingDataCommand;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\UI\Form\UpdateBillingDataForm;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class UpdateBillingDataAction extends AbstractCommandBusAwareController
{
    #[Route(
        '{_locale}/account/me/update-billing-data',
        name: 'app.account.update-billing-data',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(Request $request): Response
    {
        /** @var User $currentUser */
        $currentUser = $this->getUser();

        $initialData = UpdateBillingDataCommand::fromUser($currentUser);
        $form = $this->createForm(UpdateBillingDataForm::class, $initialData);
        $form->handleRequest($request);

        if (!$form->isSubmitted() || !$form->isValid()) {
            return $this->render('pages/account/forms/update_billing_data.twig', [
                'form' => $form->createView(),
                'account' => $currentUser,
            ]);
        }

        /** @var UpdateBillingDataCommand $command */
        $command = $form->getData();
        $this->do($command);

        return $this->redirectToRoute('app.account.view', ['userId' => 'me']);
    }
}
