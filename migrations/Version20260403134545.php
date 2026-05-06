<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260403134545 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE contact_request (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, full_name VARCHAR(120) NOT NULL, email VARCHAR(180) NOT NULL, company VARCHAR(160) DEFAULT NULL, phone VARCHAR(40) DEFAULT NULL, message CLOB NOT NULL, status VARCHAR(16) NOT NULL, ip_address VARCHAR(64) DEFAULT NULL, user_agent VARCHAR(512) DEFAULT NULL, created_at DATETIME NOT NULL)');
        $this->addSql('CREATE INDEX idx_contact_request_status ON contact_request (status)');
        $this->addSql('CREATE INDEX idx_contact_request_created_at ON contact_request (created_at)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__home_page AS SELECT id, brand_name, brand_line, hero_greeting, hero_title, hero_role, hero_location, hero_description, hero_primary_cta_label, hero_primary_cta_url, hero_secondary_cta_label, hero_secondary_cta_url, hero_image_light_path, hero_image_dark_path, about_image_path, about_title, about_content, resume_download_label, resume_download_path, testimonial_title, testimonial_intro, education_title, experience_title, skills_title, interests_title, statistics_title, work_phases_title, projects_title, projects_intro, cta_title, cta_button_label, cta_button_url, footer_copyright, social_heading, about_video_url, cta_description FROM home_page');
        $this->addSql('DROP TABLE home_page');
        $this->addSql('CREATE TABLE home_page (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, brand_name VARCHAR(120) NOT NULL, brand_line VARCHAR(120) NOT NULL, hero_greeting VARCHAR(120) NOT NULL, hero_title VARCHAR(160) NOT NULL, hero_role VARCHAR(120) NOT NULL, hero_location VARCHAR(120) NOT NULL, hero_description CLOB NOT NULL, hero_primary_cta_label VARCHAR(120) NOT NULL, hero_primary_cta_url VARCHAR(255) NOT NULL, hero_secondary_cta_label VARCHAR(120) NOT NULL, hero_secondary_cta_url VARCHAR(255) NOT NULL, hero_image_light_path VARCHAR(255) NOT NULL, hero_image_dark_path VARCHAR(255) NOT NULL, about_image_path VARCHAR(255) NOT NULL, about_title VARCHAR(255) NOT NULL, about_content CLOB NOT NULL, resume_download_label VARCHAR(120) NOT NULL, resume_download_path VARCHAR(255) NOT NULL, testimonial_title VARCHAR(160) NOT NULL, testimonial_intro CLOB NOT NULL, education_title VARCHAR(120) NOT NULL, experience_title VARCHAR(120) NOT NULL, skills_title VARCHAR(120) NOT NULL, interests_title VARCHAR(120) NOT NULL, statistics_title VARCHAR(120) NOT NULL, work_phases_title VARCHAR(120) NOT NULL, projects_title VARCHAR(120) NOT NULL, projects_intro CLOB NOT NULL, cta_title VARCHAR(160) NOT NULL, cta_button_label VARCHAR(120) NOT NULL, cta_button_url VARCHAR(255) NOT NULL, footer_copyright VARCHAR(255) NOT NULL, social_heading VARCHAR(120) NOT NULL, about_video_url VARCHAR(255) NOT NULL, cta_description CLOB NOT NULL)');
        $this->addSql('INSERT INTO home_page (id, brand_name, brand_line, hero_greeting, hero_title, hero_role, hero_location, hero_description, hero_primary_cta_label, hero_primary_cta_url, hero_secondary_cta_label, hero_secondary_cta_url, hero_image_light_path, hero_image_dark_path, about_image_path, about_title, about_content, resume_download_label, resume_download_path, testimonial_title, testimonial_intro, education_title, experience_title, skills_title, interests_title, statistics_title, work_phases_title, projects_title, projects_intro, cta_title, cta_button_label, cta_button_url, footer_copyright, social_heading, about_video_url, cta_description) SELECT id, brand_name, brand_line, hero_greeting, hero_title, hero_role, hero_location, hero_description, hero_primary_cta_label, hero_primary_cta_url, hero_secondary_cta_label, hero_secondary_cta_url, hero_image_light_path, hero_image_dark_path, about_image_path, about_title, about_content, resume_download_label, resume_download_path, testimonial_title, testimonial_intro, education_title, experience_title, skills_title, interests_title, statistics_title, work_phases_title, projects_title, projects_intro, cta_title, cta_button_label, cta_button_url, footer_copyright, social_heading, about_video_url, cta_description FROM __temp__home_page');
        $this->addSql('DROP TABLE __temp__home_page');
        $this->addSql('CREATE TEMPORARY TABLE __temp__project_card AS SELECT id, title, image_path, project_url, sort_order, home_page_id, category_label, summary, link_label FROM project_card');
        $this->addSql('DROP TABLE project_card');
        $this->addSql('CREATE TABLE project_card (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(180) NOT NULL, image_path VARCHAR(255) NOT NULL, project_url VARCHAR(255) NOT NULL, sort_order INTEGER NOT NULL, home_page_id INTEGER NOT NULL, category_label VARCHAR(120) NOT NULL, summary CLOB NOT NULL, link_label VARCHAR(120) NOT NULL, CONSTRAINT FK_2F8550CBB966A8BC FOREIGN KEY (home_page_id) REFERENCES home_page (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO project_card (id, title, image_path, project_url, sort_order, home_page_id, category_label, summary, link_label) SELECT id, title, image_path, project_url, sort_order, home_page_id, category_label, summary, link_label FROM __temp__project_card');
        $this->addSql('DROP TABLE __temp__project_card');
        $this->addSql('CREATE INDEX IDX_2F8550CBB966A8BC ON project_card (home_page_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__testimonial AS SELECT id, author_name, avatar_path, content, sort_order, home_page_id FROM testimonial');
        $this->addSql('DROP TABLE testimonial');
        $this->addSql('CREATE TABLE testimonial (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, author_name VARCHAR(120) NOT NULL, avatar_path VARCHAR(255) DEFAULT NULL, content CLOB NOT NULL, sort_order INTEGER NOT NULL, home_page_id INTEGER NOT NULL, CONSTRAINT FK_E6BDCDF7B966A8BC FOREIGN KEY (home_page_id) REFERENCES home_page (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO testimonial (id, author_name, avatar_path, content, sort_order, home_page_id) SELECT id, author_name, avatar_path, content, sort_order, home_page_id FROM __temp__testimonial');
        $this->addSql('DROP TABLE __temp__testimonial');
        $this->addSql('CREATE INDEX IDX_E6BDCDF7B966A8BC ON testimonial (home_page_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE contact_request');
        $this->addSql('CREATE TEMPORARY TABLE __temp__home_page AS SELECT id, brand_name, brand_line, hero_greeting, hero_title, hero_role, hero_location, hero_description, hero_primary_cta_label, hero_primary_cta_url, hero_secondary_cta_label, hero_secondary_cta_url, social_heading, hero_image_light_path, hero_image_dark_path, about_image_path, about_title, about_content, about_video_url, resume_download_label, resume_download_path, testimonial_title, testimonial_intro, education_title, experience_title, skills_title, interests_title, statistics_title, work_phases_title, projects_title, projects_intro, cta_title, cta_description, cta_button_label, cta_button_url, footer_copyright FROM home_page');
        $this->addSql('DROP TABLE home_page');
        $this->addSql('CREATE TABLE home_page (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, brand_name VARCHAR(120) NOT NULL, brand_line VARCHAR(120) NOT NULL, hero_greeting VARCHAR(120) NOT NULL, hero_title VARCHAR(160) NOT NULL, hero_role VARCHAR(120) NOT NULL, hero_location VARCHAR(120) NOT NULL, hero_description CLOB NOT NULL, hero_primary_cta_label VARCHAR(120) NOT NULL, hero_primary_cta_url VARCHAR(255) NOT NULL, hero_secondary_cta_label VARCHAR(120) NOT NULL, hero_secondary_cta_url VARCHAR(255) NOT NULL, social_heading VARCHAR(120) DEFAULT \'\' NOT NULL, hero_image_light_path VARCHAR(255) NOT NULL, hero_image_dark_path VARCHAR(255) NOT NULL, about_image_path VARCHAR(255) NOT NULL, about_title VARCHAR(255) NOT NULL, about_content CLOB NOT NULL, about_video_url VARCHAR(255) DEFAULT \'\' NOT NULL, resume_download_label VARCHAR(120) NOT NULL, resume_download_path VARCHAR(255) NOT NULL, testimonial_title VARCHAR(160) NOT NULL, testimonial_intro CLOB NOT NULL, education_title VARCHAR(120) NOT NULL, experience_title VARCHAR(120) NOT NULL, skills_title VARCHAR(120) NOT NULL, interests_title VARCHAR(120) NOT NULL, statistics_title VARCHAR(120) NOT NULL, work_phases_title VARCHAR(120) NOT NULL, projects_title VARCHAR(120) NOT NULL, projects_intro CLOB NOT NULL, cta_title VARCHAR(160) NOT NULL, cta_description CLOB DEFAULT \'\' NOT NULL, cta_button_label VARCHAR(120) NOT NULL, cta_button_url VARCHAR(255) NOT NULL, footer_copyright VARCHAR(255) NOT NULL)');
        $this->addSql('INSERT INTO home_page (id, brand_name, brand_line, hero_greeting, hero_title, hero_role, hero_location, hero_description, hero_primary_cta_label, hero_primary_cta_url, hero_secondary_cta_label, hero_secondary_cta_url, social_heading, hero_image_light_path, hero_image_dark_path, about_image_path, about_title, about_content, about_video_url, resume_download_label, resume_download_path, testimonial_title, testimonial_intro, education_title, experience_title, skills_title, interests_title, statistics_title, work_phases_title, projects_title, projects_intro, cta_title, cta_description, cta_button_label, cta_button_url, footer_copyright) SELECT id, brand_name, brand_line, hero_greeting, hero_title, hero_role, hero_location, hero_description, hero_primary_cta_label, hero_primary_cta_url, hero_secondary_cta_label, hero_secondary_cta_url, social_heading, hero_image_light_path, hero_image_dark_path, about_image_path, about_title, about_content, about_video_url, resume_download_label, resume_download_path, testimonial_title, testimonial_intro, education_title, experience_title, skills_title, interests_title, statistics_title, work_phases_title, projects_title, projects_intro, cta_title, cta_description, cta_button_label, cta_button_url, footer_copyright FROM __temp__home_page');
        $this->addSql('DROP TABLE __temp__home_page');
        $this->addSql('CREATE TEMPORARY TABLE __temp__project_card AS SELECT id, title, category_label, summary, image_path, link_label, project_url, sort_order, home_page_id FROM project_card');
        $this->addSql('DROP TABLE project_card');
        $this->addSql('CREATE TABLE project_card (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(180) NOT NULL, category_label VARCHAR(120) DEFAULT \'\' NOT NULL, summary CLOB DEFAULT \'\' NOT NULL, image_path VARCHAR(255) NOT NULL, link_label VARCHAR(120) DEFAULT \'\' NOT NULL, project_url VARCHAR(255) NOT NULL, sort_order INTEGER NOT NULL, home_page_id INTEGER NOT NULL, CONSTRAINT FK_2F8550CBB966A8BC FOREIGN KEY (home_page_id) REFERENCES home_page (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO project_card (id, title, category_label, summary, image_path, link_label, project_url, sort_order, home_page_id) SELECT id, title, category_label, summary, image_path, link_label, project_url, sort_order, home_page_id FROM __temp__project_card');
        $this->addSql('DROP TABLE __temp__project_card');
        $this->addSql('CREATE INDEX IDX_2F8550CBB966A8BC ON project_card (home_page_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__testimonial AS SELECT id, author_name, avatar_path, content, sort_order, home_page_id FROM testimonial');
        $this->addSql('DROP TABLE testimonial');
        $this->addSql('CREATE TABLE testimonial (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, author_name VARCHAR(120) NOT NULL, avatar_path VARCHAR(255) NOT NULL, content CLOB NOT NULL, sort_order INTEGER NOT NULL, home_page_id INTEGER NOT NULL, CONSTRAINT FK_E6BDCDF7B966A8BC FOREIGN KEY (home_page_id) REFERENCES home_page (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO testimonial (id, author_name, avatar_path, content, sort_order, home_page_id) SELECT id, author_name, avatar_path, content, sort_order, home_page_id FROM __temp__testimonial');
        $this->addSql('DROP TABLE __temp__testimonial');
        $this->addSql('CREATE INDEX IDX_E6BDCDF7B966A8BC ON testimonial (home_page_id)');
    }
}
