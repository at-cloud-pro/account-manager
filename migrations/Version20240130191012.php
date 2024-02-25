<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20240130191012 extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE service_role (
                id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
                service_id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
                friendly_name VARCHAR(255) NOT NULL,
                api_value VARCHAR(255) NOT NULL,
                description LONGTEXT DEFAULT NULL,
                created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\',
                INDEX IDX_992A3E86ED5CA9E6 (service_id),
                PRIMARY KEY(id)
            )
            DEFAULT CHARACTER SET utf8mb4
            COLLATE `utf8mb4_unicode_ci`
            ENGINE = InnoDB
        ');
        $this->addSql('
            ALTER TABLE service_role
                ADD CONSTRAINT FK_992A3E86ED5CA9E6
                    FOREIGN KEY (service_id)
                        REFERENCES service (id)
        ');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE service_role DROP FOREIGN KEY FK_992A3E86ED5CA9E6');
        $this->addSql('DROP TABLE service_role');
    }
}
