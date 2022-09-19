<?php

declare(strict_types=1);

namespace App\Service\EmailVerifier;

use App\Entity\User;
use App\Repository\UserRepository;
use App\Repository\VerifyEmailCodeRepository;
use App\Service\DateTime\DateTimeFactoryInterface;

final class EmailVerifier implements EmailVerifierInterface
{
    private VerifyEmailCodeRepository $verifyEmailCodeRepository;
    private UserRepository $userRepository;
    private DateTimeFactoryInterface $dateTimeFactory;

    public function __construct(
        VerifyEmailCodeRepository $verifyEmailCodeRepository,
        UserRepository $userRepository,
        DateTimeFactoryInterface $dateTimeFactory
    ) {
        $this->verifyEmailCodeRepository = $verifyEmailCodeRepository;
        $this->userRepository = $userRepository;
        $this->dateTimeFactory = $dateTimeFactory;
    }
    
    public function markCodeCorrect(User $user, string $code): void
    {
        $codeEntity = $this->verifyEmailCodeRepository->findOneBy([
            'user' => $user,
            'code' => $code
        ]);
        
        if(null === $codeEntity) {
            throw new \RuntimeException('Code is not correct.');
        }
        
        $user->confirmEmailIsVerified();
        $codeEntity->markUsed($this->dateTimeFactory->now());
        
        $this->userRepository->add($user, true);
        $this->verifyEmailCodeRepository->add($codeEntity);
    }
}
