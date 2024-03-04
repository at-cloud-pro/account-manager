<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Security\Voter;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Webmozart\Assert\Assert;

/** @extends Voter<non-empty-string, User> */
final class ChangeAccountLocalizationSettingsVoter extends Voter
{
    private const string ATTRIBUTE = 'account.change_localization_settings';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::ATTRIBUTE === $attribute && $subject instanceof User;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $currentUser = $token->getUser();

        if (!$currentUser instanceof User) {
            return false;
        }

        Assert::notNull($subject);

        return $currentUser->getId()->equals($subject->getId());
    }
}
