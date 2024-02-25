<?php

declare(strict_types=1);

namespace App\Common\Domain;

final class EmailList
{
    /** @var Email[] */
    private array $emails = [];

    public function add(Email $email): void
    {
        $this->emails[] = $email;
    }

    /** @return Email[] */
    public function toArray(): array
    {
        return $this->emails;
    }

    public function isEmpty(): bool
    {
        return 0 === count($this->emails);
    }

    public function has(Email $email): bool
    {
        foreach ($this->emails as $existingEmail) {
            if ($existingEmail->equals($email)) {
                return true;
            }
        }

        return false;
    }
}
