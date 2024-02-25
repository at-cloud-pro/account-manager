<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Url;

class EmptyServiceUrl extends AbstractServiceUrl
{
    #[\Override]
    public function getText(): null
    {
        return null;
    }
}
