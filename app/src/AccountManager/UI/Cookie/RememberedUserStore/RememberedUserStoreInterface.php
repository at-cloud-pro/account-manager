<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Cookie\RememberedUserStore;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

interface RememberedUserStoreInterface
{
    public function rememberUserInResponse(User $user, Request $request, Response $response): Response;

    /** @return RememberedUserCookieFlyweight[] */
    public function getRememberedUsersFromRequest(Request $request): array;
}
