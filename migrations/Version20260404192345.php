<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260404192345 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajoute le blog éditorial : articles, catégories, tags et relations.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE blog_category (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(120) NOT NULL, slug VARCHAR(140) NOT NULL, description CLOB NOT NULL, sort_order INTEGER NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX uniq_blog_category_slug ON blog_category (slug)');
        $this->addSql('CREATE TABLE blog_tag (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(120) NOT NULL, slug VARCHAR(140) NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX uniq_blog_tag_slug ON blog_tag (slug)');
        $this->addSql('CREATE TABLE blog_post (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(180) NOT NULL, slug VARCHAR(180) NOT NULL, excerpt CLOB NOT NULL, content CLOB NOT NULL, featured_image_path VARCHAR(255) DEFAULT NULL, seo_title VARCHAR(180) DEFAULT NULL, meta_description VARCHAR(320) DEFAULT NULL, canonical_url VARCHAR(255) DEFAULT NULL, og_title VARCHAR(180) DEFAULT NULL, og_description VARCHAR(320) DEFAULT NULL, no_index BOOLEAN DEFAULT 0 NOT NULL, status VARCHAR(16) NOT NULL, published_at DATETIME DEFAULT NULL, reading_time INTEGER NOT NULL, featured BOOLEAN DEFAULT 0 NOT NULL, author_name VARCHAR(120) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL, primary_category_id INTEGER DEFAULT NULL, CONSTRAINT FK_BA5AE01DB6A9FD63 FOREIGN KEY (primary_category_id) REFERENCES blog_category (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_BA5AE01DB6A9FD63 ON blog_post (primary_category_id)');
        $this->addSql('CREATE INDEX idx_blog_post_status_published_at ON blog_post (status, published_at)');
        $this->addSql('CREATE UNIQUE INDEX uniq_blog_post_slug ON blog_post (slug)');
        $this->addSql('CREATE TABLE blog_post_tag (blog_post_id INTEGER NOT NULL, blog_tag_id INTEGER NOT NULL, PRIMARY KEY (blog_post_id, blog_tag_id), CONSTRAINT FK_2E931ED7A77FBEAF FOREIGN KEY (blog_post_id) REFERENCES blog_post (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_2E931ED72F9DC6D0 FOREIGN KEY (blog_tag_id) REFERENCES blog_tag (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_2E931ED7A77FBEAF ON blog_post_tag (blog_post_id)');
        $this->addSql('CREATE INDEX IDX_2E931ED72F9DC6D0 ON blog_post_tag (blog_tag_id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE blog_post_tag');
        $this->addSql('DROP TABLE blog_post');
        $this->addSql('DROP TABLE blog_tag');
        $this->addSql('DROP TABLE blog_category');
    }
}
