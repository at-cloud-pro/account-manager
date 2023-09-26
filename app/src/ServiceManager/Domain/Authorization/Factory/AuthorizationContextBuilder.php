<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Authorization\Factory;

use App\Common\Domain\DomainList;
use App\Common\Domain\EmailList;
use App\ServiceManager\Domain\Authorization\Context\AuthorizationContext;

final class AuthorizationContextBuilder
{
    private AuthorizationContext $instance;

    public function __construct()
    {
        $this->instance = new AuthorizationContext();
    }

    public function addEmailDomains(DomainList $emailDomains): self
    {
        $this->instance->setEmailDomains($emailDomains);

        return $this;
    }

    public function addEmails(EmailList $emails): self
    {
        $this->instance->setEmails($emails);

        return $this;
    }

    public function getInstance(): AuthorizationContext
    {
        return $this->instance;
    }
}
