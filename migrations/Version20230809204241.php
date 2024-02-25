<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20230809204241 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add columns in service table for different authorization types';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('
            ALTER TABLE external_service
                ADD authorization_type VARCHAR(255) NOT NULL DEFAULT \'allow_all\',
                ADD authorization_context LONGTEXT NOT NULL COMMENT \'(DC2Type:json)\'
        ');
        $this->addSql('UPDATE external_service SET authorization_context = \'[]\'');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('
            ALTER TABLE external_service
                DROP authorization_type,
                DROP authorization_context
        ');
    }
}
