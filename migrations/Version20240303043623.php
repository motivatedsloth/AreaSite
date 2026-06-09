<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240303043623 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE import_errors (id INT AUTO_INCREMENT NOT NULL, feed_id INT DEFAULT NULL, meeting JSON NOT NULL, error VARCHAR(255) NOT NULL, INDEX IDX_4060E90551A5BC03 (feed_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE import_errors ADD CONSTRAINT FK_4060E90551A5BC03 FOREIGN KEY (feed_id) REFERENCES meeting_feed (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE import_errors DROP FOREIGN KEY FK_4060E90551A5BC03');
        $this->addSql('DROP TABLE import_errors');
    }
}
