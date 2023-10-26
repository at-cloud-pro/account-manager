<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Doctrine\Entity\User;

final readonly class UserBillingData
{
    public null|string $address;
    public null|string $companyName;
    public null|string $taxIdentifier;
    public null|string $courtRegistryIdentifier;

    public function __construct(null|string $address, null|string $companyName, null|string $taxId, null|string $courtRegistryId)
    {
        $this->address = $address;
        $this->companyName = $companyName;
        $this->taxIdentifier = $taxId;
        $this->courtRegistryIdentifier = $courtRegistryId;
    }

    public function isEmpty(): bool
    {
        return
            empty($this->address)
            && empty($this->companyName)
            && empty($this->taxIdentifier)
            && empty($this->courtRegistryIdentifier);
    }
}
