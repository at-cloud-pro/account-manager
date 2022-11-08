<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20221108193314 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create database for user events';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE user_event (
                id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
                user_id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
                payload LONGTEXT NOT NULL COMMENT \'(DC2Type:json)\',
                occurred_on DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\',
                type VARCHAR(255) NOT NULL,
                INDEX IDX_D96CF1FFA76ED395 (user_id),
                PRIMARY KEY(id)
            )
            DEFAULT CHARACTER SET utf8mb4
            COLLATE `utf8mb4_unicode_ci`
            ENGINE = InnoDB
        ');

        $this->addSql('
            ALTER TABLE user_event
                ADD CONSTRAINT FK_D96CF1FFA76ED395
                FOREIGN KEY (user_id)
                REFERENCES user (id)
        ');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user_event DROP FOREIGN KEY FK_D96CF1FFA76ED395');
        $this->addSql('DROP TABLE user_event');
    }
}
