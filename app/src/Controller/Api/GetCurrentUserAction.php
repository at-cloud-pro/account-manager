<?php

declare(strict_types=1);

namespace App\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

final class GetCurrentUserAction extends AbstractController
{
    #[Route('/api/account/me', name: 'app_account_me', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        $payload = [
            'id' => '00000000-0000-0000-0000-000000000000',
            'name' => 'John Doe',
        ];

        return $this->json($payload);
    }
}
