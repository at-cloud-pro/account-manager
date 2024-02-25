<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20220918081805 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add table to store user email verification codes. Add entry in user for registration source.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE verify_email_code (
                id INT AUTO_INCREMENT NOT NULL,
                user_id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
                code VARCHAR(6) NOT NULL,
                created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\',
                used_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\',
                INDEX IDX_323C2C6CA76ED395 (user_id),
                PRIMARY KEY(id)
            )
            DEFAULT CHARACTER SET utf8mb4
            COLLATE `utf8mb4_unicode_ci`
            ENGINE = InnoDB
            ');

        $this->addSql('
            ALTER TABLE verify_email_code 
            ADD CONSTRAINT FK_323C2C6CA76ED395
            FOREIGN KEY (user_id)
            REFERENCES user (id)
        ');

        $this->addSql('
            ALTER TABLE user
            ADD registration_source VARCHAR(255) NOT NULL DEFAULT  \'from_admin_admission\'
        ');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user DROP registration_source');

        $this->addSql('
            ALTER TABLE verify_email_code
            DROP FOREIGN KEY FK_323C2C6CA76ED395
        ');
        $this->addSql('DROP TABLE verify_email_code');
    }
}
