<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20221207155032 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE annonce_recherche ADD pays VARCHAR(255) DEFAULT NULL, ADD departement VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE annonce_trouve ADD pays VARCHAR(255) NOT NULL, ADD departement VARCHAR(255) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE annonce_recherche DROP pays, DROP departement');
        $this->addSql('ALTER TABLE annonce_trouve DROP pays, DROP departement');
    }
}
