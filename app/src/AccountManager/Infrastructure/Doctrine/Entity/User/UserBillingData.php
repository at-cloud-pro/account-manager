<?php

declare(strict_types=1);

namespace App\AccountManager\Infrastructure\Doctrine\Entity\User;

final readonly class UserBillingData
{
    public string|null $address;
    public string|null $companyName;
    public string|null $taxIdentifier;
    public string|null $courtRegistryIdentifier;

    public function __construct(string|null $address, string|null $companyName, string|null $taxId, string|null $courtRegistryId)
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
