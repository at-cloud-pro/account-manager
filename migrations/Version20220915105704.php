<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20220915105704 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add unique indexes on external service friendly and canonical names';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE UNIQUE INDEX UNIQ_383F4391105B4C0C ON external_service (friendly_name)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_383F4391674D812 ON external_service (canonical_name)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP INDEX UNIQ_383F4391105B4C0C ON external_service');
        $this->addSql('DROP INDEX UNIQ_383F4391674D812 ON external_service');
    }
}
