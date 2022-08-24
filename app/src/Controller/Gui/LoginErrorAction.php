<?php

declare(strict_types=1);

namespace App\Controller\Gui;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class LoginErrorAction extends AbstractController
{
    #[Route('/error/{error}', name: 'app_error', methods: ['GET', 'POST'])]
    public function __invoke(string $error): Response
    {
        $responseMatrix = [
            'no-callback-params' => 'Brak parametrów zwrotnych URL.',
            'service-not-recognized' => 'Host zwrotny nie został rozpoznany.',
        ];

        if (!in_array($error, array_keys($responseMatrix))) {
            throw $this->createNotFoundException();
        }

        return $this->render('/errors/generic_error.html.twig', [
            'message' => $responseMatrix[$error],
        ]);
    }
}
