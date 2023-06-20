<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20230615224418 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add columns for language and country';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('
            ALTER TABLE user
                ADD app_language VARCHAR(5) NOT NULL DEFAULT \'en\',
                ADD country VARCHAR(2) NOT NULL DEFAULT \'US\'
        ');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('
            ALTER TABLE user
                DROP app_language,
                DROP country
        ');
    }
}
