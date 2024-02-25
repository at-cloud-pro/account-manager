<?php

declare(strict_types=1);

namespace App\Common\Infrastructure\Symfony\Validator;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Infrastructure\Symfony\Validator\Constraints\ValidTwoFactorAuthorizationCode;
use Scheb\TwoFactorBundle\Security\TwoFactor\Provider\Totp\TotpAuthenticatorInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

final class ValidTwoFactorAuthorizationCodeValidator extends ConstraintValidator
{
    public function __construct(private readonly TotpAuthenticatorInterface $totpAuthenticator, private readonly Security $security) {}

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ValidTwoFactorAuthorizationCode) {
            return;
        }

        /** @var User $currentUser */
        $currentUser = $this->security->getUser();
        $codeIsValid = $this->totpAuthenticator->checkCode($currentUser, $value);

        if ($codeIsValid) {
            return;
        }

        $this->context
            ->buildViolation($constraint->message)
            ->addViolation()
        ;
    }
}
