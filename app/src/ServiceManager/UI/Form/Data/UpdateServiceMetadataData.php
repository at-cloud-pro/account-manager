<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Data;

use App\ServiceManager\Domain\Description\AbstractServiceDescription;
use App\ServiceManager\Domain\ServiceTagList;
use App\ServiceManager\Domain\Url\AbstractServiceUrl;
use App\ServiceManager\Infrastructure\Doctrine\Entity\Service;

final class UpdateServiceMetadataData
{
    public AbstractServiceDescription $description;
    public ServiceTagList $tags;
    public AbstractServiceUrl $url;

    public static function fromService(Service $service): self
    {
        $data = new self();
        $data->description = $service->getDescription();
        $data->tags = $service->getTags();
        $data->url = $service->getUrl();

        return $data;
    }
}
