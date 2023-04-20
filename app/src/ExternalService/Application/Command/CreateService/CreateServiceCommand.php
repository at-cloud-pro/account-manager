<?php

declare(strict_types=1);

namespace App\ExternalService\Application\Command\CreateService;

use Symfony\Component\Uid\Uuid;

final readonly class CreateServiceCommand
{
    public Uuid $id;
    public string $canonicalName;
    public string $friendlyName;
    public Uuid $creatorId;

    public function __construct(Uuid $id, string $canonicalName, string $friendlyName, Uuid $creatorId)
    {
        $this->id = $id;
        $this->canonicalName = $canonicalName;
        $this->friendlyName = $friendlyName;
        $this->creatorId = $creatorId;
    }
}
