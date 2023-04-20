<?php

declare(strict_types=1);

namespace App\ExternalService\Domain;

enum ExternalServiceBoardMemberType: string
{
    case Owner = 'owner';
}
