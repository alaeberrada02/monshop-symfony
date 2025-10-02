<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250506201530 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE promotion ADD expires_at DATETIME DEFAULT NULL, DROP active, CHANGE code code VARCHAR(100) NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_C11D7DD177153098 ON promotion (code)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            DROP INDEX UNIQ_C11D7DD177153098 ON promotion
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE promotion ADD active TINYINT(1) NOT NULL, DROP expires_at, CHANGE code code VARCHAR(255) NOT NULL
        SQL);
    }
}
