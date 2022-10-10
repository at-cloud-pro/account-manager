<?php

declare(strict_types=1);

namespace App\Common\UI\Controller\Gui\Security;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class LoginErrorAction extends AbstractController
{
    #[Route('/error/{errorKey}', name: 'app_error', methods: ['GET', 'POST'])]
    public function __invoke(string $errorKey): Response
    {
        $allowedErrorKeys = ['no-callback-params', 'service-not-recognized'];

        if (!in_array($errorKey, $allowedErrorKeys)) {
            throw $this->createNotFoundException();
        }

        return $this->render('domain/errors/generic_error.html.twig', [
            'errorKey' => $errorKey,
        ]);
    }
}
