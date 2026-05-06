<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260401211115 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create the initial portfolio schema.';
    }

    public function up(Schema $schema): void
    {
        $adminUser = $schema->createTable('admin_user');
        $this->addPrimaryKey($adminUser);
        $adminUser->addColumn('email', 'string', ['length' => 180]);
        $adminUser->addColumn('roles', 'text');
        $adminUser->addColumn('password', 'string', ['length' => 255]);
        $adminUser->addUniqueIndex(['email'], 'uniq_admin_user_email');

        $homePage = $schema->createTable('home_page');
        $this->addPrimaryKey($homePage);
        $homePage->addColumn('brand_name', 'string', ['length' => 120]);
        $homePage->addColumn('brand_line', 'string', ['length' => 120]);
        $homePage->addColumn('hero_greeting', 'string', ['length' => 120]);
        $homePage->addColumn('hero_title', 'string', ['length' => 160]);
        $homePage->addColumn('hero_role', 'string', ['length' => 120]);
        $homePage->addColumn('hero_location', 'string', ['length' => 120]);
        $homePage->addColumn('hero_description', 'text');
        $homePage->addColumn('hero_primary_cta_label', 'string', ['length' => 120]);
        $homePage->addColumn('hero_primary_cta_url', 'string', ['length' => 255]);
        $homePage->addColumn('hero_secondary_cta_label', 'string', ['length' => 120]);
        $homePage->addColumn('hero_secondary_cta_url', 'string', ['length' => 255]);
        $homePage->addColumn('hero_image_light_path', 'string', ['length' => 255]);
        $homePage->addColumn('hero_image_dark_path', 'string', ['length' => 255]);
        $homePage->addColumn('about_image_path', 'string', ['length' => 255]);
        $homePage->addColumn('about_title', 'string', ['length' => 255]);
        $homePage->addColumn('about_content', 'text');
        $homePage->addColumn('resume_download_label', 'string', ['length' => 120]);
        $homePage->addColumn('resume_download_path', 'string', ['length' => 255]);
        $homePage->addColumn('testimonial_title', 'string', ['length' => 160]);
        $homePage->addColumn('testimonial_intro', 'text');
        $homePage->addColumn('education_title', 'string', ['length' => 120]);
        $homePage->addColumn('experience_title', 'string', ['length' => 120]);
        $homePage->addColumn('skills_title', 'string', ['length' => 120]);
        $homePage->addColumn('interests_title', 'string', ['length' => 120]);
        $homePage->addColumn('statistics_title', 'string', ['length' => 120]);
        $homePage->addColumn('work_phases_title', 'string', ['length' => 120]);
        $homePage->addColumn('projects_title', 'string', ['length' => 120]);
        $homePage->addColumn('projects_intro', 'text');
        $homePage->addColumn('cta_title', 'string', ['length' => 160]);
        $homePage->addColumn('cta_button_label', 'string', ['length' => 120]);
        $homePage->addColumn('cta_button_url', 'string', ['length' => 255]);
        $homePage->addColumn('footer_copyright', 'string', ['length' => 255]);

        $interestItem = $schema->createTable('interest_item');
        $this->addPrimaryKey($interestItem);
        $interestItem->addColumn('label', 'string', ['length' => 120]);
        $interestItem->addColumn('icon_key', 'string', ['length' => 120]);
        $interestItem->addColumn('sort_order', 'integer');
        $interestItem->addColumn('home_page_id', 'integer');
        $interestItem->addIndex(['home_page_id'], 'idx_b135a592b966a8bc');
        $interestItem->addForeignKeyConstraint('home_page', ['home_page_id'], ['id'], [], 'fk_b135a592b966a8bc');

        $projectCard = $schema->createTable('project_card');
        $this->addPrimaryKey($projectCard);
        $projectCard->addColumn('title', 'string', ['length' => 180]);
        $projectCard->addColumn('image_path', 'string', ['length' => 255]);
        $projectCard->addColumn('project_url', 'string', ['length' => 255]);
        $projectCard->addColumn('sort_order', 'integer');
        $projectCard->addColumn('home_page_id', 'integer');
        $projectCard->addIndex(['home_page_id'], 'idx_2f8550cbb966a8bc');
        $projectCard->addForeignKeyConstraint('home_page', ['home_page_id'], ['id'], [], 'fk_2f8550cbb966a8bc');

        $skillItem = $schema->createTable('skill_item');
        $this->addPrimaryKey($skillItem);
        $skillItem->addColumn('label', 'string', ['length' => 120]);
        $skillItem->addColumn('percentage', 'integer');
        $skillItem->addColumn('sort_order', 'integer');
        $skillItem->addColumn('home_page_id', 'integer');
        $skillItem->addIndex(['home_page_id'], 'idx_585ab9acb966a8bc');
        $skillItem->addForeignKeyConstraint('home_page', ['home_page_id'], ['id'], [], 'fk_585ab9acb966a8bc');

        $socialLink = $schema->createTable('social_link');
        $this->addPrimaryKey($socialLink);
        $socialLink->addColumn('label', 'string', ['length' => 80]);
        $socialLink->addColumn('url', 'string', ['length' => 255]);
        $socialLink->addColumn('icon_class', 'string', ['length' => 120]);
        $socialLink->addColumn('sort_order', 'integer');
        $socialLink->addColumn('home_page_id', 'integer');
        $socialLink->addIndex(['home_page_id'], 'idx_79bd4a95b966a8bc');
        $socialLink->addForeignKeyConstraint('home_page', ['home_page_id'], ['id'], [], 'fk_79bd4a95b966a8bc');

        $statisticItem = $schema->createTable('statistic_item');
        $this->addPrimaryKey($statisticItem);
        $statisticItem->addColumn('label', 'string', ['length' => 160]);
        $statisticItem->addColumn('value_label', 'string', ['length' => 120]);
        $statisticItem->addColumn('sort_order', 'integer');
        $statisticItem->addColumn('home_page_id', 'integer');
        $statisticItem->addIndex(['home_page_id'], 'idx_18606147b966a8bc');
        $statisticItem->addForeignKeyConstraint('home_page', ['home_page_id'], ['id'], [], 'fk_18606147b966a8bc');

        $testimonial = $schema->createTable('testimonial');
        $this->addPrimaryKey($testimonial);
        $testimonial->addColumn('author_name', 'string', ['length' => 120]);
        $testimonial->addColumn('avatar_path', 'string', ['length' => 255]);
        $testimonial->addColumn('content', 'text');
        $testimonial->addColumn('sort_order', 'integer');
        $testimonial->addColumn('home_page_id', 'integer');
        $testimonial->addIndex(['home_page_id'], 'idx_e6bdcdf7b966a8bc');
        $testimonial->addForeignKeyConstraint('home_page', ['home_page_id'], ['id'], [], 'fk_e6bdcdf7b966a8bc');

        $timelineEntry = $schema->createTable('timeline_entry');
        $this->addPrimaryKey($timelineEntry);
        $timelineEntry->addColumn('group_name', 'string', ['length' => 255]);
        $timelineEntry->addColumn('title', 'string', ['length' => 255]);
        $timelineEntry->addColumn('subtitle', 'string', ['length' => 255]);
        $timelineEntry->addColumn('period_label', 'string', ['length' => 120]);
        $timelineEntry->addColumn('description', 'text');
        $timelineEntry->addColumn('sort_order', 'integer');
        $timelineEntry->addColumn('home_page_id', 'integer');
        $timelineEntry->addIndex(['home_page_id'], 'idx_b4f1036b966a8bc');
        $timelineEntry->addForeignKeyConstraint('home_page', ['home_page_id'], ['id'], [], 'fk_b4f1036b966a8bc');

        $workPhaseItem = $schema->createTable('work_phase_item');
        $this->addPrimaryKey($workPhaseItem);
        $workPhaseItem->addColumn('step_number', 'integer');
        $workPhaseItem->addColumn('label', 'string', ['length' => 160]);
        $workPhaseItem->addColumn('sort_order', 'integer');
        $workPhaseItem->addColumn('home_page_id', 'integer');
        $workPhaseItem->addIndex(['home_page_id'], 'idx_f4ff35e3b966a8bc');
        $workPhaseItem->addForeignKeyConstraint('home_page', ['home_page_id'], ['id'], [], 'fk_f4ff35e3b966a8bc');

        $messengerMessages = $schema->createTable('messenger_messages');
        $this->addPrimaryKey($messengerMessages);
        $messengerMessages->addColumn('body', 'text');
        $messengerMessages->addColumn('headers', 'text');
        $messengerMessages->addColumn('queue_name', 'string', ['length' => 190]);
        $messengerMessages->addColumn('created_at', 'datetime_immutable');
        $messengerMessages->addColumn('available_at', 'datetime_immutable');
        $messengerMessages->addColumn('delivered_at', 'datetime_immutable', ['notnull' => false]);
        $messengerMessages->addIndex(
            ['queue_name', 'available_at', 'delivered_at', 'id'],
            'idx_75ea56e0fb7336f0e3bd61ce16ba31dbbf396750'
        );
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE admin_user');
        $this->addSql('DROP TABLE home_page');
        $this->addSql('DROP TABLE interest_item');
        $this->addSql('DROP TABLE project_card');
        $this->addSql('DROP TABLE skill_item');
        $this->addSql('DROP TABLE social_link');
        $this->addSql('DROP TABLE statistic_item');
        $this->addSql('DROP TABLE testimonial');
        $this->addSql('DROP TABLE timeline_entry');
        $this->addSql('DROP TABLE work_phase_item');
        $this->addSql('DROP TABLE messenger_messages');
    }

    private function addPrimaryKey(\Doctrine\DBAL\Schema\Table $table): void
    {
        $table->addColumn('id', 'integer', ['autoincrement' => true]);
        $table->setPrimaryKey(['id']);
    }
}
