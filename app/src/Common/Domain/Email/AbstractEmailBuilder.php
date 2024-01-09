<?php

declare(strict_types=1);

namespace App\Common\Domain\Email;

use App\AccountManager\Infrastructure\Doctrine\Entity\User\User;
use Symfony\Component\Mime\Address;
use Symfony\Contracts\Translation\TranslatorInterface;

abstract readonly class AbstractEmailBuilder
{
    private const string SUBJECT_TRANSLATION_DOMAIN = 'emails';

    public function __construct(private TranslatorInterface $translator) {}

    public function translateFromEmailDomain(string $key, string $locale): string
    {
        return $this->translator->trans($key, domain: self::SUBJECT_TRANSLATION_DOMAIN, locale: $locale);
    }

    protected static function getAddressFromUser(User $user): Address
    {
        return new Address($user->getEmail()->toString(), $user->getName());
    }
}
