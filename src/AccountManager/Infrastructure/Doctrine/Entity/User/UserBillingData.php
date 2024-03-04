<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Doctrine\Entity\User;

final readonly class UserBillingData
{
    public function __construct(
        public ?string $address,
        public ?string $companyName,
        public ?string $taxIdentifier,
        public ?string $courtRegistryIdentifier
    ) {}

    public function isEmpty(): bool
    {
        return
            null === $this->address
            && null === $this->companyName
            && null === $this->taxIdentifier
            && null === $this->courtRegistryIdentifier;
    }
}
