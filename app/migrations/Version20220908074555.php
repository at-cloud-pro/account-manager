<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20220908074555 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add service and environments database structure';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE external_service (
                id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
                friendly_name VARCHAR(255) NOT NULL,
                canonical_name VARCHAR(255) NOT NULL,
                PRIMARY KEY(id)
            ) DEFAULT CHARACTER SET utf8mb4
            COLLATE `utf8mb4_unicode_ci`
            ENGINE = InnoDB'
        );
        
        $this->addSql('
            CREATE TABLE external_service_environment (
                id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
                external_service_id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
                host VARCHAR(255) NOT NULL,
                url VARCHAR(255) NOT NULL,
                name VARCHAR(255) NOT NULL,
                INDEX IDX_AC5A663EF7A22634 (external_service_id),
                PRIMARY KEY(id)
            ) 
            DEFAULT CHARACTER SET utf8mb4
            COLLATE `utf8mb4_unicode_ci`
            ENGINE = InnoDB
        ');
        
        $this->addSql('
            ALTER TABLE external_service_environment
            ADD CONSTRAINT FK_AC5A663EF7A22634
            FOREIGN KEY (external_service_id)
            REFERENCES external_service (id)
        ');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE external_service_environment DROP FOREIGN KEY FK_AC5A663EF7A22634');
        $this->addSql('DROP TABLE external_service');
        $this->addSql('DROP TABLE external_service_environment');
    }
}
