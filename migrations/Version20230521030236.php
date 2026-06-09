<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230521030236 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'import events to event and attachment';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('INSERT INTO attachment (name, file) select id, file from events where file is not null');
        $this->addsql('insert into event (name, description, start, end, type) select id, document, start, stop, type from events');
        $this->addsql('update attachment, event set attachment.event_id = event.id where attachment.name = event.name');
        $this->addsql('update attachment, event set attachment.name = "flyer" where attachment.event_id = event.id and event.type = 3');
        $this->addsql('update attachment, event set attachment.name = "minutes" where attachment.name != "flyer"');
        $this->addsql('update event, events, (select user.id as u, fos_user.id as f from user join fos_user on user.email = fos_user.email) as owners set event.owner_id = owners.u where event.name = events.id and events.owner_id = owners.f');
        $this->addsql('update event, events set event.name = events.name where event.name = events.id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DELETE FROM attachment');
        $this->addSql('DELETE FROM event');
    }
}
