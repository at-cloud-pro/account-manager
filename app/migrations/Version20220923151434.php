<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20220923151434 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add field allowing to store datetime once password is changed';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('
            ALTER TABLE user
            ADD password_last_change DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\',
            CHANGE registration_source registration_source VARCHAR(255) NOT NULL
        ');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('
            ALTER TABLE user DROP password_last_change,
            CHANGE registration_source registration_source VARCHAR(255) DEFAULT \'from_admin_admission\' NOT NULL
            ');
    }
}
