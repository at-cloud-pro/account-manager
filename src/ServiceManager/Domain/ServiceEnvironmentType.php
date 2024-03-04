<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain;

enum ServiceEnvironmentType: string
{
    case Production = 'production';

    case Development = 'development';
}
