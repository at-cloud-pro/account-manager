<?php

declare(strict_types=1);

namespace App\AccountManager\Application\Command;

use Symfony\Component\Uid\Uuid;

final readonly class RemoveProfileCommand
{
    public Uuid $profileId;

    public function __construct(Uuid $profileId)
    {
        $this->profileId = $profileId;
    }
}
