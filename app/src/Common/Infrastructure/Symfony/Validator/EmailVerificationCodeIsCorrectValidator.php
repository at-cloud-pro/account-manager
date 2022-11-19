<?php

declare(strict_types=1);

namespace App\Common\Infrastructure\Symfony\Validator;

use App\Common\Infrastructure\Doctrine\Entity\VerifyEmailCode;
use App\Common\Infrastructure\Doctrine\Repository\VerifyEmailCodeRepository;
use App\Common\Infrastructure\Symfony\Validator\Constraints\EmailVerificationCodeIsCorrect;
use App\User\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\Security\Core\Security;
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
