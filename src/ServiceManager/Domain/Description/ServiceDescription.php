<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Description;

final class ServiceDescription extends AbstractServiceDescription
{
    public function __construct(private readonly string $text) {}

    #[\Override]
    public function getText(): string
    {
        return $this->text;
    }
}
