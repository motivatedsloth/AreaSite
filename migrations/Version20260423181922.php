<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260423181922 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE meeting_district (meeting_id INT NOT NULL, district_id INT NOT NULL, INDEX IDX_A250795267433D9C (meeting_id), INDEX IDX_A2507952B08FA272 (district_id), PRIMARY KEY(meeting_id, district_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('INSERT INTO meeting_district (meeting_id, district_id) SELECT meeting_id, district_id from district_meeting');
        $this->addSql('CREATE TABLE meeting_location_district (meeting_location_id INT NOT NULL, district_id INT NOT NULL, INDEX IDX_E3A1CF12A2D2FFB (meeting_location_id), INDEX IDX_E3A1CF1B08FA272 (district_id), PRIMARY KEY(meeting_location_id, district_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE meeting_district ADD CONSTRAINT FK_A250795267433D9C FOREIGN KEY (meeting_id) REFERENCES meeting (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE meeting_district ADD CONSTRAINT FK_A2507952B08FA272 FOREIGN KEY (district_id) REFERENCES district (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE meeting_location_district ADD CONSTRAINT FK_E3A1CF12A2D2FFB FOREIGN KEY (meeting_location_id) REFERENCES meeting_location (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE meeting_location_district ADD CONSTRAINT FK_E3A1CF1B08FA272 FOREIGN KEY (district_id) REFERENCES district (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE district_meeting DROP FOREIGN KEY FK_49CC1D04B08FA272');
        $this->addSql('ALTER TABLE district_meeting DROP FOREIGN KEY FK_49CC1D0467433D9C');
        $this->addSql('DROP TABLE district_meeting');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE district_meeting (district_id INT NOT NULL, meeting_id INT NOT NULL, INDEX IDX_49CC1D04B08FA272 (district_id), INDEX IDX_49CC1D0467433D9C (meeting_id), PRIMARY KEY(district_id, meeting_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE district_meeting ADD CONSTRAINT FK_49CC1D04B08FA272 FOREIGN KEY (district_id) REFERENCES district (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE district_meeting ADD CONSTRAINT FK_49CC1D0467433D9C FOREIGN KEY (meeting_id) REFERENCES meeting (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE meeting_district DROP FOREIGN KEY FK_A250795267433D9C');
        $this->addSql('ALTER TABLE meeting_district DROP FOREIGN KEY FK_A2507952B08FA272');
        $this->addSql('ALTER TABLE meeting_location_district DROP FOREIGN KEY FK_E3A1CF12A2D2FFB');
        $this->addSql('ALTER TABLE meeting_location_district DROP FOREIGN KEY FK_E3A1CF1B08FA272');
        $this->addSql('DROP TABLE meeting_district');
        $this->addSql('DROP TABLE meeting_location_district');
    }
}
