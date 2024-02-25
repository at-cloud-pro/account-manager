<?php

declare(strict_types=1);

namespace App\Common\Domain;

final readonly class Email
{
    private string $email;

    public function __construct(string $email)
    {
        if (!(bool) filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Invalid email address');
        }

        $this->email = $email;
    }

    public function toString(): string
    {
        return $this->email;
    }

    public function getDomain(): Domain
    {
        [, $domain] = explode('@', $this->email);

        return new Domain($domain);
    }

    public function equals(self $email): bool
    {
        return $this->email === $email->toString();
    }
}
