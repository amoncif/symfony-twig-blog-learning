<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260403143000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add contact requests storage for the public contact form';
    }

    public function up(Schema $schema): void
    {
        if ($schema->hasTable('contact_request')) {
            return;
        }

        $contactRequest = $schema->createTable('contact_request');
        $contactRequest->addColumn('id', 'integer', ['autoincrement' => true]);
        $contactRequest->addColumn('full_name', 'string', ['length' => 120]);
        $contactRequest->addColumn('email', 'string', ['length' => 180]);
        $contactRequest->addColumn('company', 'string', ['length' => 160, 'notnull' => false]);
        $contactRequest->addColumn('phone', 'string', ['length' => 40, 'notnull' => false]);
        $contactRequest->addColumn('message', 'text');
        $contactRequest->addColumn('status', 'string', ['length' => 16]);
        $contactRequest->addColumn('ip_address', 'string', ['length' => 64, 'notnull' => false]);
        $contactRequest->addColumn('user_agent', 'string', ['length' => 512, 'notnull' => false]);
        $contactRequest->addColumn('created_at', 'datetime_immutable');
        $contactRequest->setPrimaryKey(['id']);
        $contactRequest->addIndex(['status'], 'idx_contact_request_status');
        $contactRequest->addIndex(['created_at'], 'idx_contact_request_created_at');
    }

    public function down(Schema $schema): void
    {
        if (!$schema->hasTable('contact_request')) {
            return;
        }

        $schema->dropTable('contact_request');
    }
}
