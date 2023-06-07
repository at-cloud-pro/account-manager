<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Symfony\Validator;

use App\User\Infrastructure\Doctrine\Entity\EmailConfirmation\VerifyEmailCode;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use App\User\Infrastructure\Doctrine\Repository\VerifyEmailCodeRepository;
use App\User\Infrastructure\Symfony\Validator\Constraint\EmailVerificationCodeIsCorrect;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

final class EmailVerificationCodeIsCorrectValidator extends ConstraintValidator
{
    private Security $security;
    private VerifyEmailCodeRepository $verifyEmailCodeRepository;

    public function __construct(Security $security, VerifyEmailCodeRepository $verifyEmailCodeRepository)
    {
        $this->security = $security;
        $this->verifyEmailCodeRepository = $verifyEmailCodeRepository;
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof EmailVerificationCodeIsCorrect) {
            return;
        }

        // this should be checked by previous checks
        if (!is_string($value)) {
            return;
        }

        $user = $this->security->getUser();

        if (!$user instanceof User) {
            return;
        }

        $codeEntity = $this->verifyEmailCodeRepository->findOneBy(
            ['user' => $user, 'code' => $value, 'usedAt' => null],
            ['createdAt' => 'DESC']
        );

        // we're good
        if ($codeEntity instanceof VerifyEmailCode) {
            return;
        }

        $this->failValidation($constraint->message);
    }

    private function failValidation(string $message): void
    {
        $this->context->buildViolation($message)->addViolation();
    }
}
