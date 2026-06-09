<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240208123842 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE meeting_slug (id INT AUTO_INCREMENT NOT NULL, feed_id INT NOT NULL, meeting_id INT NOT NULL, slug VARCHAR(255) NOT NULL, INDEX IDX_746C63B051A5BC03 (feed_id), INDEX IDX_746C63B067433D9C (meeting_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE meeting_slug ADD CONSTRAINT FK_746C63B051A5BC03 FOREIGN KEY (feed_id) REFERENCES meeting_feed (id)');
        $this->addSql('ALTER TABLE meeting_slug ADD CONSTRAINT FK_746C63B067433D9C FOREIGN KEY (meeting_id) REFERENCES meeting (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE meeting_slug DROP FOREIGN KEY FK_746C63B051A5BC03');
        $this->addSql('ALTER TABLE meeting_slug DROP FOREIGN KEY FK_746C63B067433D9C');
        $this->addSql('DROP TABLE meeting_slug');
    }
}
