<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Url;

final class ServiceUrl extends AbstractServiceUrl
{
    public function __construct(private readonly string $text) {}

    #[\Override]
    public function getText(): string
    {
        return $this->text;
    }
}
