<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260403234500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add navigation log table for public page visits.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE navigation_log (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, page_label VARCHAR(120) NOT NULL, route_name VARCHAR(120) NOT NULL, path VARCHAR(255) NOT NULL, method VARCHAR(16) NOT NULL, device_type VARCHAR(32) DEFAULT NULL, ip_address VARCHAR(64) DEFAULT NULL, referrer_url VARCHAR(512) DEFAULT NULL, user_agent VARCHAR(512) DEFAULT NULL, created_at DATETIME NOT NULL --(DC2Type:datetime_immutable)
)');
        $this->addSql('CREATE INDEX idx_navigation_log_created_at ON navigation_log (created_at)');
        $this->addSql('CREATE INDEX idx_navigation_log_route_name ON navigation_log (route_name)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE navigation_log');
    }
}
