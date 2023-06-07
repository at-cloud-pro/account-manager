<?php

declare(strict_types=1);

namespace migrations;

use App\User\Infrastructure\Doctrine\Entity\User\User;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20230607000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add separate column for storing information about user email being confirmed';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user ADD email_confirmed TINYINT(1) NOT NULL DEFAULT 0');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE user DROP email_confirmed');
    }
}
