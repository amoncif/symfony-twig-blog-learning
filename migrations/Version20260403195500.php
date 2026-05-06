<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260403195500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add detailed project content fields for homepage modals.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("ALTER TABLE project_card ADD COLUMN detail_title VARCHAR(180) NOT NULL DEFAULT ''");
        $this->addSql("ALTER TABLE project_card ADD COLUMN detail_context CLOB NOT NULL DEFAULT ''");
        $this->addSql("ALTER TABLE project_card ADD COLUMN detail_intervention CLOB NOT NULL DEFAULT ''");
        $this->addSql("ALTER TABLE project_card ADD COLUMN detail_stack VARCHAR(255) NOT NULL DEFAULT ''");
        $this->addSql("ALTER TABLE project_card ADD COLUMN detail_outcome CLOB NOT NULL DEFAULT ''");
        $this->addSql("ALTER TABLE project_card ADD COLUMN detail_facts CLOB NOT NULL DEFAULT ''");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE project_card DROP COLUMN detail_title');
        $this->addSql('ALTER TABLE project_card DROP COLUMN detail_context');
        $this->addSql('ALTER TABLE project_card DROP COLUMN detail_intervention');
        $this->addSql('ALTER TABLE project_card DROP COLUMN detail_stack');
        $this->addSql('ALTER TABLE project_card DROP COLUMN detail_outcome');
        $this->addSql('ALTER TABLE project_card DROP COLUMN detail_facts');
    }
}
