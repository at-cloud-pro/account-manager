<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Action\Gui\SignIn;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SignInErrorAction extends AbstractController
{
    #[Route(
        '{_locale}/error/{errorKey}',
        name: 'app.generic_error_page',
        requirements: ['_locale' => '%app.supported_locale%']
    )]
    public function __invoke(string $errorKey): Response
    {
        $allowedErrorKeys = [
            'no-callback-params',
            'service-not-recognized',
            'service-disabled',
            'not-authorized',
        ];

        if (!in_array($errorKey, $allowedErrorKeys, true)) {
            throw $this->createNotFoundException();
        }

        return $this->render('pages/landing/sign_in_error.html.twig', [
            'errorKey' => $errorKey,
        ]);
    }
}
