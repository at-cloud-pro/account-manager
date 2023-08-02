<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Symfony\Validator;

use App\AccountManager\Infrastructure\Doctrine\Entity\EmailConfirmation\ConfirmEmailCode;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\AccountManager\Infrastructure\Doctrine\Repository\ConfirmEmailCodeRepository;
use App\AccountManager\Infrastructure\Symfony\Validator\Constraint\EmailVerificationCodeIsCorrect;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

final class EmailVerificationCodeIsCorrectValidator extends ConstraintValidator
{
    private Security $security;
    private ConfirmEmailCodeRepository $confirmEmailCodeRepository;

    public function __construct(Security $security, ConfirmEmailCodeRepository $confirmEmailCodeRepository)
    {
        $this->security = $security;
        $this->confirmEmailCodeRepository = $confirmEmailCodeRepository;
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

        $codeEntity = $this->confirmEmailCodeRepository->findOneBy(
            ['user' => $user, 'code' => $value, 'usedAt' => null],
            ['createdAt' => 'DESC']
        );

        // we're good
        if ($codeEntity instanceof ConfirmEmailCode) {
            return;
        }

        $this->failValidation($constraint->message);
    }

    private function failValidation(string $message): void
    {
        $this->context->buildViolation($message)->addViolation();
    }
}
