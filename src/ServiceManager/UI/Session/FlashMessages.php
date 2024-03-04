<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Session;

final class FlashMessages
{
    public const string SERVICE_ROLE_CREATED = 'flashes.service.role_created';
    public const string SERVICE_ROLE_EDITED = 'flashes.service.role_edited';
    public const string SERVICE_ROLE_REMOVED = 'flashes.service.role_removed';

    private function __construct() {}
}
