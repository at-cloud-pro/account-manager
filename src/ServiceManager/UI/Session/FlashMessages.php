<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Session;

final class FlashMessages
{
    public const string SERVICE_ROLE_CREATED = 'flashes.service.role_created';
    public const string SERVICE_ROLE_CREATED_AND_ADDED_TO_PROFILES = 'flashes.service.role_created_and_added_to_profiles';
    public const string SERVICE_ROLE_EDITED = 'flashes.service.role_edited';
    public const string SERVICE_ROLE_EDITED_AND_ADDED_TO_PROFILES = 'flashes.service.role_edited_and_added_to_profiles';
    public const string SERVICE_ROLE_REMOVED = 'flashes.service.role_removed';

    private function __construct() {}
}
