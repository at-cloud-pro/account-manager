<?php

declare(strict_types=1);

namespace App\Security;

abstract class Firewall
{
    public const NAME_GUI = 'gui';
    public const NAME_API = 'api';
    public const NAME_DEV = 'dev';
}
