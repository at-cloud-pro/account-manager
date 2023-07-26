<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command\CreateEnvironment;

use App\ServiceManager\Domain\ServiceEnvironmentType;
use Symfony\Component\Uid\Uuid;

final readonly class CreateEnvironmentCommand
{
    public Uuid $serviceId;
    public Uuid $id;
    public string $host;
    public string $url;
    public string $name;
    public ServiceEnvironmentType $type;

    public function __construct(Uuid $serviceId, Uuid $id, string $host, string $url, string $name, ServiceEnvironmentType $type)
    {
        $this->serviceId = $serviceId;
        $this->id = $id;
        $this->host = $host;
        $this->url = $url;
        $this->name = $name;
        $this->type = $type;
    }
}
