<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240129043227 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE district_meeting (district_id INT NOT NULL, meeting_id INT NOT NULL, INDEX IDX_49CC1D04B08FA272 (district_id), INDEX IDX_49CC1D0467433D9C (meeting_id), PRIMARY KEY(district_id, meeting_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE intergroup_meeting (intergroup_id INT NOT NULL, meeting_id INT NOT NULL, INDEX IDX_479C30C17B672A1A (intergroup_id), INDEX IDX_479C30C167433D9C (meeting_id), PRIMARY KEY(intergroup_id, meeting_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE district_meeting ADD CONSTRAINT FK_49CC1D04B08FA272 FOREIGN KEY (district_id) REFERENCES district (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE district_meeting ADD CONSTRAINT FK_49CC1D0467433D9C FOREIGN KEY (meeting_id) REFERENCES meeting (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE intergroup_meeting ADD CONSTRAINT FK_479C30C17B672A1A FOREIGN KEY (intergroup_id) REFERENCES intergroup (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE intergroup_meeting ADD CONSTRAINT FK_479C30C167433D9C FOREIGN KEY (meeting_id) REFERENCES meeting (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE meeting ADD virtual_only TINYINT(1) NOT NULL, ADD virtual_info LONGTEXT DEFAULT NULL, DROP virtual_url, DROP virtual_url_notes, DROP virtual_phone, DROP virtual_phone_notes, CHANGE district organizing_group_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE meeting ADD CONSTRAINT FK_F515E139456B467F FOREIGN KEY (organizing_group_id) REFERENCES `group` (id)');
        $this->addSql('CREATE INDEX IDX_F515E139456B467F ON meeting (organizing_group_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE district_meeting DROP FOREIGN KEY FK_49CC1D04B08FA272');
        $this->addSql('ALTER TABLE district_meeting DROP FOREIGN KEY FK_49CC1D0467433D9C');
        $this->addSql('ALTER TABLE intergroup_meeting DROP FOREIGN KEY FK_479C30C17B672A1A');
        $this->addSql('ALTER TABLE intergroup_meeting DROP FOREIGN KEY FK_479C30C167433D9C');
        $this->addSql('DROP TABLE district_meeting');
        $this->addSql('DROP TABLE intergroup_meeting');
        $this->addSql('ALTER TABLE meeting DROP FOREIGN KEY FK_F515E139456B467F');
        $this->addSql('DROP INDEX IDX_F515E139456B467F ON meeting');
        $this->addSql('ALTER TABLE meeting ADD virtual_url VARCHAR(255) DEFAULT NULL, ADD virtual_url_notes VARCHAR(255) DEFAULT NULL, ADD virtual_phone VARCHAR(128) DEFAULT NULL, ADD virtual_phone_notes VARCHAR(255) DEFAULT NULL, DROP virtual_only, DROP virtual_info, CHANGE organizing_group_id district INT DEFAULT NULL');
    }
}
