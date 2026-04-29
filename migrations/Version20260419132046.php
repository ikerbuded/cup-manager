<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260419132046 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE equip ADD COLUMN partits_jugats INTEGER DEFAULT 0 NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__equip AS SELECT id, nom, grup, punts, golsfavor, gols_contra, escut, color FROM equip');
        $this->addSql('DROP TABLE equip');
        $this->addSql('CREATE TABLE equip (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, grup VARCHAR(2) DEFAULT NULL, punts INTEGER NOT NULL, golsfavor INTEGER NOT NULL, gols_contra INTEGER NOT NULL, escut VARCHAR(255) DEFAULT NULL, color VARCHAR(7) DEFAULT NULL)');
        $this->addSql('INSERT INTO equip (id, nom, grup, punts, golsfavor, gols_contra, escut, color) SELECT id, nom, grup, punts, golsfavor, gols_contra, escut, color FROM __temp__equip');
        $this->addSql('DROP TABLE __temp__equip');
    }
}
