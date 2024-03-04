<?php

declare(strict_types=1);

namespace App\AccountManager\UI\Cookie\RememberedUserStore;

final class RememberedUserCookieFlyweight
{
    public readonly string $name;
    public readonly string $email;

    public function __construct(string $name, string $email)
    {
        $this->email = $email;
        $this->name = $name;
    }
}
