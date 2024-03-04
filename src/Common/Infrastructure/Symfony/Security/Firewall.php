<?php

declare(strict_types=1);

namespace App\Common\Infrastructure\Symfony\Security;

abstract class Firewall
{
    public const NAME_GUI = 'gui';
    public const NAME_API = 'api';
    public const NAME_DEV = 'dev';
}
