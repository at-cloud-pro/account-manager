<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20240130190246 extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('RENAME TABLE external_service TO service');
        $this->addSql('RENAME TABLE external_service_board TO service_board');
        $this->addSql('RENAME TABLE external_service_environment TO service_environment');

        $this->addSql('ALTER TABLE profile RENAME COLUMN external_service_id TO service_id');
        $this->addSql('ALTER TABLE service_environment RENAME COLUMN external_service_id TO service_id');
        $this->addSql('ALTER TABLE service_board RENAME COLUMN external_service_id TO service_id');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('RENAME TABLE service TO external_service');
        $this->addSql('RENAME TABLE service_board TO external_service_board');
        $this->addSql('RENAME TABLE service_environment TO external_service_environment');

        $this->addSql('ALTER TABLE profile RENAME COLUMN service_id TO external_service_id');
        $this->addSql('ALTER TABLE service_environment RENAME COLUMN service_id TO external_service_id');
        $this->addSql('ALTER TABLE service_board RENAME COLUMN service_id to external_service_id');
    }
}
