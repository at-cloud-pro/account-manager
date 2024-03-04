<?php

declare(strict_types=1);

namespace App\ServiceManager\Domain\Authorization\Context;

use App\Common\Domain\Domain;
use App\Common\Domain\DomainList;
use App\Common\Domain\Email;
use App\Common\Domain\EmailList;

final class AuthorizationContext
{
    private const EMAILS_KEY = 'emails';
    private const EMAIL_DOMAINS_KEY = 'emailDomains';

    private EmailList $emails;
    private DomainList $emailDomains;

    public function __construct()
    {
        $this->emails = new EmailList();
        $this->emailDomains = new DomainList();
    }

    /** @return mixed[] */
    public function toArray(): array
    {
        return [
            self::EMAILS_KEY => array_map(fn (Email $email) => $email->toString(), $this->emails->toArray()),
            self::EMAIL_DOMAINS_KEY => array_map(fn (Domain $domain) => $domain->toString(), $this->emailDomains->toArray()),
        ];
    }

    /** @param mixed[] $array */
    public static function fromArray(array $array): self
    {
        $self = new self();

        $emails = new EmailList();
        if (array_key_exists(self::EMAILS_KEY, $array)) {
            foreach ($array[self::EMAILS_KEY] as $email) {
                $emails->add(new Email($email));
            }
        }

        $self->emails = $emails;

        $emailDomains = new DomainList();
        if (array_key_exists(self::EMAIL_DOMAINS_KEY, $array)) {
            foreach ($array[self::EMAIL_DOMAINS_KEY] as $domain) {
                $emailDomains->add(new Domain($domain));
            }
        }
        $self->emailDomains = $emailDomains;

        return $self;
    }

    public function setEmailDomains(DomainList $emailDomains): void
    {
        $this->emailDomains = $emailDomains;
    }

    public function setEmails(EmailList $emails): void
    {
        $this->emails = $emails;
    }

    public function getEmailDomains(): DomainList
    {
        return $this->emailDomains;
    }

    public function getEmails(): EmailList
    {
        return $this->emails;
    }
}
