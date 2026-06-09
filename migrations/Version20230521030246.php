<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230521030246 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'import events to event and attachment';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('INSERT INTO attachment (name, file) select name, file from pages where file is not null');
        $this->addsql('insert into page (name, slug, content, owner_id ) select name, slug, content, 1 from pages');
        $this->addsql('update attachment, page set attachment.page_id = page.id where page.slug = "archives" and attachment.name in ("Alcoholics Anonymous History in Wisconsin", "Archives Room Hours", "English Group History Form", "Espanol Group History Form", "What to send to archives")');
        $this->addsql('update attachment, page set attachment.page_id = page.id where page.slug = "corrections" and attachment.name in ("PreRelease Request - For Inmates", "PreRelease Request - For Inmates - Spanish", "Pre-release form - for outside volunteers - Spanish", "Pre-release form - for outside volunteers")');
        $this->addsql('update attachment, page set attachment.page_id = page.id where page.slug = "accessibilities" and attachment.name in ("AA ACCESSIBILITY SELF ASSESSMENT GUIDE")');
        $this->addsql('update attachment, page set attachment.page_id = page.id where page.slug = "business" and attachment.event_id is null and attachment.page_id is null');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DELETE FROM page');
        $this->addSql('DELETE FROM attachment where page_id is not null');
    }
}
