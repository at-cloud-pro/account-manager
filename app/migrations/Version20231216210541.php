<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20231216210541 extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('
            ALTER TABLE profile
                CHANGE last_used_at last_used_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'
        ');
        $this->addSql('
            ALTER TABLE user
                ADD totp_secret VARCHAR(255) DEFAULT NULL,
                ADD totp_secret_set_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\',
                ADD totp_successfully_configured_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'
        ');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('
            ALTER TABLE user
                DROP totp_secret,
                DROP totp_secret_set_at,
                DROP totp_successfully_configured_at
        ');
        $this->addSql('
            ALTER TABLE profile
                CHANGE last_used_at last_used_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'
        ');
    }
}
