<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20231210191458 extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('
            ALTER TABLE external_service
                ADD description LONGTEXT NULL,
                ADD tags JSON NOT NULL,
                ADD url VARCHAR(255) NULL
        ');
        $this->addSql("
            UPDATE external_service
            SET tags = '[]'
        ");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('
            ALTER TABLE external_service
                DROP description,
                DROP tags,
                DROP url
        ');
    }
}
