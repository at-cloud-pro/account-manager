<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain;

enum ServiceBoardMemberType: string
{
    case Owner = 'owner';

    case Manager = 'manager';
}
