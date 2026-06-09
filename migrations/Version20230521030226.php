<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230521030226 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'import users from fos_user table';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $conn = $this->connection;
        $sql = 'select email, roles, fullname from fos_user where id in (select distinct owner_id from events)';
        $stat = $conn->prepare($sql);
        $res = $stat->executeQuery([])->fetchAllAssociative();
        $sql = 'insert ignore into user (email, roles, full_name, enabled, locked) values(:email, :roles, :fullname, 0, 0)';
        $stat = $conn->prepare($sql);
        foreach($res as $row){
            $row['roles'] = json_encode(unserialize($row['roles']));
            $stat->executeQuery($row);
        }
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
    }
}
