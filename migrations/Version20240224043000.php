<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240224043000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE transactions (id INT AUTO_INCREMENT NOT NULL, meeting_id INT NOT NULL, feed_id INT DEFAULT NULL, user_id INT DEFAULT NULL, reviewer_id INT DEFAULT NULL, data LONGTEXT NOT NULL, timestamp DATETIME NOT NULL, status SMALLINT NOT NULL, notes LONGTEXT DEFAULT NULL, INDEX IDX_EAA81A4C67433D9C (meeting_id), INDEX IDX_EAA81A4C51A5BC03 (feed_id), INDEX IDX_EAA81A4CA76ED395 (user_id), INDEX IDX_EAA81A4C70574616 (reviewer_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE transactions ADD CONSTRAINT FK_EAA81A4C67433D9C FOREIGN KEY (meeting_id) REFERENCES meeting (id)');
        $this->addSql('ALTER TABLE transactions ADD CONSTRAINT FK_EAA81A4C51A5BC03 FOREIGN KEY (feed_id) REFERENCES meeting_feed (id)');
        $this->addSql('ALTER TABLE transactions ADD CONSTRAINT FK_EAA81A4CA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE transactions ADD CONSTRAINT FK_EAA81A4C70574616 FOREIGN KEY (reviewer_id) REFERENCES user (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE transactions DROP FOREIGN KEY FK_EAA81A4C67433D9C');
        $this->addSql('ALTER TABLE transactions DROP FOREIGN KEY FK_EAA81A4C51A5BC03');
        $this->addSql('ALTER TABLE transactions DROP FOREIGN KEY FK_EAA81A4CA76ED395');
        $this->addSql('ALTER TABLE transactions DROP FOREIGN KEY FK_EAA81A4C70574616');
        $this->addSql('DROP TABLE transactions');
    }
}
