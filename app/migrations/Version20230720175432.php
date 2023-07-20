<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;


final class Version20230720175432 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add column for service environment type';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("
            ALTER TABLE external_service_environment
            ADD type VARCHAR(255) NOT NULL DEFAULT 'development'
        ");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('
            ALTER TABLE external_service_environment
            DROP type
        ');
    }
}
