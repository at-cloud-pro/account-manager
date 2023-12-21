<?php

declare(strict_types=1);

namespace App\Common\Infrastructure\Symfony\Validator;

use App\AccountManager\Application\Query\CheckTwoFactorAuthorizationCodeQueryInterface;
use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use App\Common\Infrastructure\Symfony\Validator\Constraints\ValidTwoFactorAuthorizationCode;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

final class ValidTwoFactorAuthorizationCodeValidator extends ConstraintValidator
{
    public function __construct(private readonly CheckTwoFactorAuthorizationCodeQueryInterface $query, private readonly Security $security) {}

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ValidTwoFactorAuthorizationCode) {
            return;
        }

        /** @var User $currentUser */
        $currentUser = $this->security->getUser();
        $codeIsValid = ($this->query)($currentUser, $value);

        if ($codeIsValid) {
            return;
        }

        $this->context
            ->buildViolation($constraint->message)
            ->addViolation()
        ;
    }
}
