<?php

declare(strict_types=1);

namespace App\AccountManager\Domain\Service\EmailVerification;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Repository\ConfirmEmailCodeRepository;
use App\AccountManager\Infrastructure\Doctrine\Repository\UserRepository;
use App\Common\Domain\Service\DateTime\DateTimeFactoryInterface;
use App\Common\Infrastructure\Symfony\Security\Firewall;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;

final class EmailVerifier implements EmailVerifierInterface
{
    private ConfirmEmailCodeRepository $confirmEmailCodeRepository;
    private UserRepository $userRepository;
    private DateTimeFactoryInterface $dateTimeFactory;
    private TokenStorageInterface $tokenStorage;

    public function __construct(
        ConfirmEmailCodeRepository $confirmEmailCodeRepository,
        UserRepository $userRepository,
        DateTimeFactoryInterface $dateTimeFactory,
        TokenStorageInterface $tokenStorage,
    ) {
        $this->confirmEmailCodeRepository = $confirmEmailCodeRepository;
        $this->userRepository = $userRepository;
        $this->dateTimeFactory = $dateTimeFactory;
        $this->tokenStorage = $tokenStorage;
    }

    public function markCodeCorrect(User $user, string $code): void
    {
        $codeEntity = $this->confirmEmailCodeRepository->findOneBy([
            'user' => $user,
            'code' => $code,
            'usedAt' => null,
        ]);

        if (null === $codeEntity) {
            throw new \RuntimeException('Code is not correct or already used.');
        }

        $user->confirmEmailAddress(new \DateTimeImmutable());
        $codeEntity->markUsed($this->dateTimeFactory->now());

        $this->userRepository->add($user, true);
        $this->confirmEmailCodeRepository->add($codeEntity);

        // Symfony will log out user while authenticating their e-mail, hence workaround
        $token = new UsernamePasswordToken($user, Firewall::NAME_GUI, $user->getRoles());
        $this->tokenStorage->setToken($token);
    }
}
