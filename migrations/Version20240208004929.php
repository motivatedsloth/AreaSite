<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240208004929 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE meeting ADD disbanded TINYINT(1) NOT NULL');
        $this->addSql('ALTER TABLE meeting_location ADD user_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE meeting_location ADD CONSTRAINT FK_CD0FA41EA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_CD0FA41EA76ED395 ON meeting_location (user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE meeting DROP disbanded');
        $this->addSql('ALTER TABLE meeting_location DROP FOREIGN KEY FK_CD0FA41EA76ED395');
        $this->addSql('DROP INDEX IDX_CD0FA41EA76ED395 ON meeting_location');
        $this->addSql('ALTER TABLE meeting_location DROP user_id');
    }
}
