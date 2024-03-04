<?php

declare(strict_types=1);

namespace App\ServiceManager\UI\Form\Data;

use App\Common\Domain\DomainList;
use App\Common\Domain\EmailList;

final class AuthorizationContextData
{
    public EmailList $emails;
    public DomainList $emailDomains;
}
