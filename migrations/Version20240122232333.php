<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20240122232333 extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE external_service ADD is_role_authorization_enabled TINYINT(1) NOT NULL');
        $this->addSql('UPDATE external_service SET is_role_authorization_enabled = 0');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE external_service DROP is_role_authorization_enabled');
    }
}
