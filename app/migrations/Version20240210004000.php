<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20240210004000 extends AbstractMigration
{
    public function up(Schema $schema): void
    {
        $this->addSql('
            CREATE TABLE profiles_service_roles (
                profile_id BINARY(16) NOT NULL,
                service_role_id BINARY(16) NOT NULL,
                INDEX IDX_E666D561CCFA12B8 (profile_id),
                INDEX IDX_E666D56119877030 (service_role_id),
                PRIMARY KEY(profile_id, service_role_id)
            )
            DEFAULT CHARACTER SET utf8mb4
            COLLATE `utf8mb4_unicode_ci`
        ');
        $this->addSql('
            ALTER TABLE profiles_service_roles
            ADD CONSTRAINT FK_E666D561CCFA12B8
            FOREIGN KEY (profile_id)
            REFERENCES profile (id)
            ON DELETE CASCADE
        ');
        $this->addSql('
            ALTER TABLE profiles_service_roles
            ADD CONSTRAINT FK_E666D56119877030
            FOREIGN KEY (service_role_id)
            REFERENCES service_role (id)
            ON DELETE CASCADE
        ');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('
            ALTER TABLE profiles_service_roles
            DROP FOREIGN KEY FK_E666D561CCFA12B8
        ');
        $this->addSql('
            ALTER TABLE profiles_service_roles
            DROP FOREIGN KEY FK_E666D56119877030
        ');
        $this->addSql('DROP TABLE profiles_service_roles');
    }
}
