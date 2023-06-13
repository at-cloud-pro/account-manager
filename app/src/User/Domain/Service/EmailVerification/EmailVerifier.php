<?php

declare(strict_types=1);

namespace App\User\Domain\Service\EmailVerification;

use App\Common\Domain\Service\DateTime\DateTimeFactoryInterface;
use App\Common\Infrastructure\Symfony\Security\Firewall;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\Infrastructure\Doctrine\Repository\UserRepository;
use App\User\Infrastructure\Doctrine\Repository\VerifyEmailCodeRepository;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;

final class EmailVerifier implements EmailVerifierInterface
{
    private VerifyEmailCodeRepository $verifyEmailCodeRepository;
    private UserRepository $userRepository;
    private DateTimeFactoryInterface $dateTimeFactory;
    private TokenStorageInterface $tokenStorage;

    public function __construct(
        VerifyEmailCodeRepository $verifyEmailCodeRepository,
        UserRepository $userRepository,
        DateTimeFactoryInterface $dateTimeFactory,
        TokenStorageInterface $tokenStorage,
    ) {
        $this->verifyEmailCodeRepository = $verifyEmailCodeRepository;
        $this->userRepository = $userRepository;
        $this->dateTimeFactory = $dateTimeFactory;
        $this->tokenStorage = $tokenStorage;
    }

    public function markCodeCorrect(User $user, string $code): void
    {
        $codeEntity = $this->verifyEmailCodeRepository->findOneBy([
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
        $this->verifyEmailCodeRepository->add($codeEntity);

        // Symfony will log out user while authenticating their e-mail, hence workaround
        $token = new UsernamePasswordToken($user, Firewall::NAME_GUI, $user->getRoles());
        $this->tokenStorage->setToken($token);
    }
}
