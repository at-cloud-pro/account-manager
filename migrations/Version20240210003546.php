<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20240210003546 extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('
            ALTER TABLE profile
            CHANGE id id BINARY(16) NOT NULL,
            CHANGE user_id user_id BINARY(16) NOT NULL,
            CHANGE service_id service_id BINARY(16) NOT NULL,
            CHANGE created_at created_at DATETIME NOT NULL,
            CHANGE last_used_at last_used_at DATETIME NOT NULL
        ');
        $this->addSql('
            ALTER TABLE profile
            RENAME INDEX idx_8157aa0ff7a22634 TO IDX_8157AA0FED5CA9E6
        ');
        $this->addSql('
            ALTER TABLE profile
            RENAME INDEX idx_8157aa0fa76ed395f7a22634 TO IDX_8157AA0FA76ED395ED5CA9E6
        ');
        $this->addSql('
            ALTER TABLE service
            CHANGE id id BINARY(16) NOT NULL
        ');
        $this->addSql('
            ALTER TABLE service
            RENAME INDEX uniq_383f4391105b4c0c TO UNIQ_E19D9AD2105B4C0C
        ');
        $this->addSql('
            ALTER TABLE service
            RENAME INDEX uniq_383f4391674d812 TO UNIQ_E19D9AD2674D812
        ');
        $this->addSql('
            ALTER TABLE service_board
            CHANGE id id BINARY(16) NOT NULL,
            CHANGE user_id user_id BINARY(16) NOT NULL,
            CHANGE service_id service_id BINARY(16) NOT NULL
        ');
        $this->addSql('
            ALTER TABLE service_board
            RENAME INDEX idx_99377c7ba76ed395 TO IDX_F124C6A0A76ED395
        ');
        $this->addSql('
            ALTER TABLE service_board
            RENAME INDEX idx_99377c7bf7a22634 TO IDX_F124C6A0ED5CA9E6
        ');
        $this->addSql('
            ALTER TABLE service_environment
            CHANGE id id BINARY(16) NOT NULL,
            CHANGE service_id service_id BINARY(16) NOT NULL
        ');
        $this->addSql('
            ALTER TABLE service_environment
            RENAME INDEX idx_ac5a663ef7a22634 TO IDX_8ABCF88EED5CA9E6
        ');
        $this->addSql('
            ALTER TABLE service_role
            CHANGE id id BINARY(16) NOT NULL,
            CHANGE service_id service_id BINARY(16) NOT NULL,
            CHANGE created_at created_at DATETIME NOT NULL
        ');
        $this->addSql('
            ALTER TABLE user
            CHANGE id id BINARY(16) NOT NULL,
            CHANGE created_at created_at DATETIME NOT NULL,
            CHANGE password_last_change password_last_change DATETIME NOT NULL,
            CHANGE totp_secret_set_at totp_secret_set_at DATETIME DEFAULT NULL,
            CHANGE totp_successfully_configured_at totp_successfully_configured_at DATETIME DEFAULT NULL
        ');
        $this->addSql('
            ALTER TABLE user_event
            CHANGE id id BINARY(16) NOT NULL,
            CHANGE user_id user_id BINARY(16) NOT NULL,
            CHANGE occurred_on occurred_on DATETIME NOT NULL
        ');
        $this->addSql('
            ALTER TABLE verify_email_code
            CHANGE user_id user_id BINARY(16) NOT NULL,
            CHANGE created_at created_at DATETIME NOT NULL,
            CHANGE used_at used_at DATETIME DEFAULT NULL
        ');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('
            ALTER TABLE service_board
            CHANGE id id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
            CHANGE user_id user_id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
            CHANGE service_id service_id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\'
        ');
        $this->addSql('
            ALTER TABLE service_board
            RENAME INDEX idx_f124c6a0ed5ca9e6 TO IDX_99377C7BF7A22634
        ');
        $this->addSql('
            ALTER TABLE service_board
            RENAME INDEX idx_f124c6a0a76ed395 TO IDX_99377C7BA76ED395
        ');
        $this->addSql('
            ALTER TABLE service_environment
            CHANGE id id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
            CHANGE service_id service_id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\'
        ');
        $this->addSql('
            ALTER TABLE service_environment
            RENAME INDEX idx_8abcf88eed5ca9e6 TO IDX_AC5A663EF7A22634
        ');
        $this->addSql('
            ALTER TABLE profile
            CHANGE id id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
            CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\',
            CHANGE last_used_at last_used_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\',
            CHANGE user_id user_id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
            CHANGE service_id service_id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\'
        ');
        $this->addSql('
            ALTER TABLE profile
            RENAME INDEX idx_8157aa0fa76ed395ed5ca9e6 TO IDX_8157AA0FA76ED395F7A22634
        ');
        $this->addSql('
            ALTER TABLE profile
            RENAME INDEX idx_8157aa0fed5ca9e6 TO IDX_8157AA0FF7A22634
        ');
        $this->addSql('
            ALTER TABLE verify_email_code
            CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\',
            CHANGE used_at used_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\',
            CHANGE user_id user_id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\'
        ');
        $this->addSql('
            ALTER TABLE service_role
            CHANGE id id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
            CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\',
            CHANGE service_id service_id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\'
        ');
        $this->addSql('
            ALTER TABLE service
            CHANGE id id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\'
        ');
        $this->addSql('
            ALTER TABLE service
            RENAME INDEX uniq_e19d9ad2674d812 TO UNIQ_383F4391674D812
        ');
        $this->addSql('
            ALTER TABLE service
            RENAME INDEX uniq_e19d9ad2105b4c0c TO UNIQ_383F4391105B4C0C
        ');
        $this->addSql('
            ALTER TABLE user_event
            CHANGE id id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
            CHANGE occurred_on occurred_on DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\',
            CHANGE user_id user_id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\'
        ');
        $this->addSql('
            ALTER TABLE user
            CHANGE id id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid)\',
            CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\',
            CHANGE password_last_change password_last_change DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\',
            CHANGE totp_secret_set_at totp_secret_set_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\',
            CHANGE totp_successfully_configured_at totp_successfully_configured_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'
        ');
    }
}
