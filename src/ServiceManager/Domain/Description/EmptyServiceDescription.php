<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Description;

final class EmptyServiceDescription extends AbstractServiceDescription
{
    #[\Override]
    public function getText(): null
    {
        return null;
    }
}
