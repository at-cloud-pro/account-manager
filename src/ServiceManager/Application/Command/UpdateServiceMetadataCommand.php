<?php

declare(strict_types=1);

namespace App\ServiceManager\Application\Command;

use App\ServiceManager\Domain\Description\AbstractServiceDescription;
use App\ServiceManager\Domain\ServiceTagList;
use App\ServiceManager\Domain\Url\AbstractServiceUrl;
use Symfony\Component\Uid\Uuid;

final class UpdateServiceMetadataCommand
{
    public function __construct(
        public Uuid $serviceId,
        public AbstractServiceDescription $description,
        public ServiceTagList $tags,
        public AbstractServiceUrl $url,
    ) {}
}
