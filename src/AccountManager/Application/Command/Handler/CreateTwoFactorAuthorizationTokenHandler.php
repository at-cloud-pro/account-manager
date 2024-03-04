<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command\Handler;

use App\AccountManager\Application\Command\CreateTwoFactorAuthorizationTokenCommand;
use App\AccountManager\Domain\Store\UserStoreInterface;
use Scheb\TwoFactorBundle\Security\TwoFactor\Provider\Totp\TotpAuthenticatorInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class CreateTwoFactorAuthorizationTokenHandler
{
    public function __construct(private TotpAuthenticatorInterface $totpAuthenticator, private UserStoreInterface $userStore) {}

    public function __invoke(CreateTwoFactorAuthorizationTokenCommand $command): void
    {
        $user = $this->userStore->get($command->userId);

        $secret = $this->totpAuthenticator->generateSecret();
        $user->configureTwoFactorAuthentication($secret);

        $this->userStore->store($user);
    }
}
