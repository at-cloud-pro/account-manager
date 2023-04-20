<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230420220142 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add table for board of external service';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE external_service_board (
                id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
                user_id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
                external_service_id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
                board_member_type VARCHAR(255) NOT NULL,
                INDEX IDX_99377C7BA76ED395 (user_id),
                INDEX IDX_99377C7BF7A22634 (external_service_id),
                PRIMARY KEY(id)
            )
            DEFAULT CHARACTER SET utf8mb4
            COLLATE `utf8mb4_unicode_ci`
            ENGINE = InnoDB
        ');
        $this->addSql('
            ALTER TABLE external_service_board
                ADD CONSTRAINT FK_99377C7BA76ED395
                FOREIGN KEY (user_id)
                REFERENCES user (id)
        ');
        $this->addSql('
            ALTER TABLE external_service_board
                ADD CONSTRAINT FK_99377C7BF7A22634
                FOREIGN KEY (external_service_id)
                REFERENCES external_service (id)
        ');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE external_service_board DROP FOREIGN KEY FK_99377C7BA76ED395');
        $this->addSql('ALTER TABLE external_service_board DROP FOREIGN KEY FK_99377C7BF7A22634');
        $this->addSql('DROP TABLE external_service_board');
    }
}
