<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240128180123 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE district (id INT AUTO_INCREMENT NOT NULL, location_id INT DEFAULT NULL, contact_id INT DEFAULT NULL, description LONGTEXT DEFAULT NULL, notes LONGTEXT DEFAULT NULL, url VARCHAR(255) DEFAULT NULL, district_number VARCHAR(10) NOT NULL, meeting_day_time VARCHAR(255) DEFAULT NULL, INDEX IDX_31C1548764D218E (location_id), INDEX IDX_31C15487E7A1254A (contact_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `group` (id INT AUTO_INCREMENT NOT NULL, contact_id INT DEFAULT NULL, name VARCHAR(255) NOT NULL, notes LONGTEXT DEFAULT NULL, url VARCHAR(255) DEFAULT NULL, INDEX IDX_6DC044C5E7A1254A (contact_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE intergroup (id INT AUTO_INCREMENT NOT NULL, location_id INT DEFAULT NULL, contact_id INT DEFAULT NULL, name VARCHAR(255) NOT NULL, notes LONGTEXT DEFAULT NULL, url VARCHAR(255) DEFAULT NULL, INDEX IDX_4645FEC064D218E (location_id), INDEX IDX_4645FEC0E7A1254A (contact_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE meeting (id INT AUTO_INCREMENT NOT NULL, location_id INT DEFAULT NULL, name VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, day LONGTEXT NOT NULL COMMENT \'(DC2Type:simple_array)\', start TIME NOT NULL, stop TIME DEFAULT NULL, types LONGTEXT NOT NULL COMMENT \'(DC2Type:simple_array)\', district INT DEFAULT NULL, virtual_url VARCHAR(255) DEFAULT NULL, virtual_url_notes VARCHAR(255) DEFAULT NULL, virtual_phone VARCHAR(128) DEFAULT NULL, virtual_phone_notes VARCHAR(255) DEFAULT NULL, updated DATETIME NOT NULL, group_number VARCHAR(128) DEFAULT NULL, INDEX IDX_F515E13964D218E (location_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE meeting_location (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(128) DEFAULT NULL, address VARCHAR(255) NOT NULL, longitude DOUBLE PRECISION NOT NULL, latitude DOUBLE PRECISION NOT NULL, notes LONGTEXT DEFAULT NULL, place_id VARCHAR(64) NOT NULL, validated DATETIME NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE district ADD CONSTRAINT FK_31C1548764D218E FOREIGN KEY (location_id) REFERENCES meeting_location (id)');
        $this->addSql('ALTER TABLE district ADD CONSTRAINT FK_31C15487E7A1254A FOREIGN KEY (contact_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE `group` ADD CONSTRAINT FK_6DC044C5E7A1254A FOREIGN KEY (contact_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE intergroup ADD CONSTRAINT FK_4645FEC064D218E FOREIGN KEY (location_id) REFERENCES meeting_location (id)');
        $this->addSql('ALTER TABLE intergroup ADD CONSTRAINT FK_4645FEC0E7A1254A FOREIGN KEY (contact_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE meeting ADD CONSTRAINT FK_F515E13964D218E FOREIGN KEY (location_id) REFERENCES meeting_location (id)');
        $this->addSql('ALTER TABLE user ADD phone VARCHAR(64) DEFAULT NULL');
        $this->addSql('ALTER TABLE messenger_messages CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE available_at available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE delivered_at delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE district DROP FOREIGN KEY FK_31C1548764D218E');
        $this->addSql('ALTER TABLE district DROP FOREIGN KEY FK_31C15487E7A1254A');
        $this->addSql('ALTER TABLE `group` DROP FOREIGN KEY FK_6DC044C5E7A1254A');
        $this->addSql('ALTER TABLE intergroup DROP FOREIGN KEY FK_4645FEC064D218E');
        $this->addSql('ALTER TABLE intergroup DROP FOREIGN KEY FK_4645FEC0E7A1254A');
        $this->addSql('ALTER TABLE meeting DROP FOREIGN KEY FK_F515E13964D218E');
        $this->addSql('DROP TABLE district');
        $this->addSql('DROP TABLE `group`');
        $this->addSql('DROP TABLE intergroup');
        $this->addSql('DROP TABLE meeting');
        $this->addSql('DROP TABLE meeting_location');
        $this->addSql('ALTER TABLE messenger_messages CHANGE created_at created_at DATETIME NOT NULL, CHANGE available_at available_at DATETIME NOT NULL, CHANGE delivered_at delivered_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE user DROP phone');
    }
}
