<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20230319163149 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add status field to external_service table in order to allow service disabling';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE external_service ADD status TINYINT(1) NOT NULL DEFAULT 1');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE external_service DROP status');
    }
}
