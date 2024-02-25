<?php

declare(strict_types=1);

namespace migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20230417164305 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add information when profile was created to profile table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('
            ALTER TABLE profile
                ADD created_at DATETIME NOT NULL DEFAULT NOW() COMMENT \'(DC2Type:datetime_immutable)\'
        ');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE profile DROP created_at');
    }
}
