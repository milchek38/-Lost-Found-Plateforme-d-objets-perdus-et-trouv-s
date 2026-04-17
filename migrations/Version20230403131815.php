<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230403131815 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        // $this->addSql('ALTER TABLE annonce_recherche DROP categorie_id');
        // $this->addSql('ALTER TABLE annonce_recherche ADD CONSTRAINT FK_C100F0D4365BF48 FOREIGN KEY (sous_categorie_id) REFERENCES sous_categorie (id)');
        // $this->addSql('CREATE INDEX IDX_C100F0D4365BF48 ON annonce_recherche (sous_categorie_id)');
        $this->addSql('ALTER TABLE transaction CHANGE statut statut enum( \'En attente de paiement\', \'En attente de validation\',\'Validé\')');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE annonce_recherche DROP FOREIGN KEY FK_C100F0D4365BF48');
        $this->addSql('DROP INDEX IDX_C100F0D4365BF48 ON annonce_recherche');
        $this->addSql('ALTER TABLE annonce_recherche ADD categorie_id INT NOT NULL');
        $this->addSql('ALTER TABLE transaction CHANGE statut statut VARCHAR(255) DEFAULT NULL');
    }
}
