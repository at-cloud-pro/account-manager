<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Role\Description;

final class EmptyRoleDescription extends AbstractRoleDescription
{
    #[\Override]
    public function getText(): null
    {
        return null;
    }
}
