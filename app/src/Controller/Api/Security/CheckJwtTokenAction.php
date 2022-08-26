<?php

declare(strict_types=1);

namespace App\Controller\Api\Security;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

final class CheckJwtTokenAction extends AbstractController
{
    #[Route('/api/security/check-my-token', name: 'api_security_token-check', methods: ['GET'])]
    public function __invoke(): JsonResponse
    {
        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
