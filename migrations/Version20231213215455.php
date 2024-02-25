<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20231213215455 extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE external_service CHANGE status status TINYINT(1) NOT NULL, CHANGE authorization_type authorization_type VARCHAR(255) NOT NULL, CHANGE authorization_context authorization_context JSON NOT NULL');
        $this->addSql('ALTER TABLE external_service_environment CHANGE type type VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE user CHANGE roles roles JSON NOT NULL, CHANGE email_confirmed email_confirmed TINYINT(1) NOT NULL, CHANGE app_language app_language VARCHAR(5) NOT NULL, CHANGE country country VARCHAR(2) NOT NULL');
        $this->addSql('ALTER TABLE user_event CHANGE payload payload JSON NOT NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE external_service_environment CHANGE type type VARCHAR(255) DEFAULT \'development\' NOT NULL');
        $this->addSql('ALTER TABLE user_event CHANGE payload payload JSON NOT NULL');
        $this->addSql('ALTER TABLE user CHANGE roles roles JSON NOT NULL, CHANGE app_language app_language VARCHAR(5) DEFAULT \'en\' NOT NULL, CHANGE country country VARCHAR(2) DEFAULT \'US\' NOT NULL, CHANGE email_confirmed email_confirmed TINYINT(1) DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE external_service CHANGE status status TINYINT(1) DEFAULT 1 NOT NULL, CHANGE authorization_type authorization_type VARCHAR(255) DEFAULT \'allow_all\' NOT NULL, CHANGE authorization_context authorization_context JSON NOT NULL');
    }
}
