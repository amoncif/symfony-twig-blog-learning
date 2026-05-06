<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260403103821 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add missing homepage and project fields required by the resume template integration';
    }

    public function up(Schema $schema): void
    {
        $homePage = $schema->getTable('home_page');
        $homePage->addColumn('social_heading', 'string', ['length' => 120, 'default' => '']);
        $homePage->addColumn('about_video_url', 'string', ['length' => 255, 'default' => '']);
        $homePage->addColumn('cta_description', 'text', ['default' => '']);

        $projectCard = $schema->getTable('project_card');
        $projectCard->addColumn('category_label', 'string', ['length' => 120, 'default' => '']);
        $projectCard->addColumn('summary', 'text', ['default' => '']);
        $projectCard->addColumn('link_label', 'string', ['length' => 120, 'default' => '']);
    }

    public function down(Schema $schema): void
    {
        $homePage = $schema->getTable('home_page');
        $homePage->dropColumn('social_heading');
        $homePage->dropColumn('about_video_url');
        $homePage->dropColumn('cta_description');

        $projectCard = $schema->getTable('project_card');
        $projectCard->dropColumn('category_label');
        $projectCard->dropColumn('summary');
        $projectCard->dropColumn('link_label');
    }
}
