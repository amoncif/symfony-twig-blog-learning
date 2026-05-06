<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260403173500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add uploadable brand logo to homepage content.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("ALTER TABLE home_page ADD COLUMN brand_logo_path VARCHAR(255) NOT NULL DEFAULT ''");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE home_page DROP COLUMN brand_logo_path');
    }
}
