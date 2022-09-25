<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20220925092458 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add Profile entity to create separation between parent profile and application-wide profile';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE profile (
                id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
                user_id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
                external_service_id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
                identifier_type VARCHAR(255) NOT NULL,
                identifier_value VARCHAR(255) NOT NULL,
                INDEX IDX_8157AA0FA76ED395 (user_id),
                INDEX IDX_8157AA0FF7A22634 (external_service_id),
                INDEX IDX_8157AA0FA76ED395F7A22634 (user_id, external_service_id),
                PRIMARY KEY(id)
            ) DEFAULT CHARACTER SET utf8mb4
            COLLATE `utf8mb4_unicode_ci`
            ENGINE = InnoDB
        ');
        
        $this->addSql('
            ALTER TABLE profile
            ADD CONSTRAINT FK_8157AA0FA76ED395
            FOREIGN KEY (user_id)
            REFERENCES user (id)
        ');
        
        $this->addSql('
            ALTER TABLE profile
            ADD CONSTRAINT FK_8157AA0FF7A22634
            FOREIGN KEY (external_service_id)
            REFERENCES external_service (id)
        ');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE profile DROP FOREIGN KEY FK_8157AA0FA76ED395');
        $this->addSql('ALTER TABLE profile DROP FOREIGN KEY FK_8157AA0FF7A22634');
        $this->addSql('DROP TABLE profile');
    }
}
