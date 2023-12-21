<?php

declare(strict_types=1);

namespace App\Tests\Fake;

use App\AccountManager\Application\Query\CheckTwoFactorAuthorizationCodeQueryInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;

final readonly class FakeCheckTwoFactorAuthorizationCodeQuery implements CheckTwoFactorAuthorizationCodeQueryInterface
{
    public function __invoke(User $user, string $code): bool
    {
        return '123456' === $code;
    }
}
