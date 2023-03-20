<?php

declare(strict_types=1);

namespace App\User\UI\Controller\Gui\SignIn;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class SignInErrorAction extends AbstractController
{
    #[Route('/error/{errorKey}', name: 'app.generic_error_page', methods: ['GET', 'POST'])]
    public function __invoke(string $errorKey): Response
    {
        $allowedErrorKeys = [
            'no-callback-params',
            'service-not-recognized',
            'external-service-disabled',
        ];

        if (!in_array($errorKey, $allowedErrorKeys)) {
            throw $this->createNotFoundException();
        }

        return $this->render('pages/sign_in_error/sign_in_error.html.twig', [
            'errorKey' => $errorKey,
        ]);
    }
}
