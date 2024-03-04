<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20221009171535 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add database entries for address and other billing data.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('
            ALTER TABLE user
            ADD billing_address VARCHAR(255) DEFAULT NULL,
            ADD billing_company_name VARCHAR(255) DEFAULT NULL,
            ADD billing_tax_identifier VARCHAR(255) DEFAULT NULL,
            ADD billing_court_registry_identifier VARCHAR(255) DEFAULT NULL
        ');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('
            ALTER TABLE user DROP billing_address,
            DROP billing_company_name,
            DROP billing_tax_identifier,
            DROP billing_court_registry_identifier
        ');
    }
}
