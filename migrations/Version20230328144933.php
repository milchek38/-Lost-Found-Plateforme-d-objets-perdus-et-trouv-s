<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230328144933 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        // $this->addSql('CREATE TABLE categorie (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        // $this->addSql('CREATE TABLE sous_categorie (id INT AUTO_INCREMENT NOT NULL, categorie_id INT NOT NULL, nom VARCHAR(130) NOT NULL, INDEX IDX_52743D7BBCF5E72D (categorie_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        // $this->addSql('ALTER TABLE sous_categorie ADD CONSTRAINT FK_52743D7BBCF5E72D FOREIGN KEY (categorie_id) REFERENCES categorie (id)');
        // $this->addSql('ALTER TABLE annonce_recherche ADD sous_categorie_id INT NOT NULL');
        // $this->addSql('ALTER TABLE annonce_recherche ADD CONSTRAINT FK_C100F0D4365BF48 FOREIGN KEY (sous_categorie_id) REFERENCES sous_categorie (id)');
        // $this->addSql('CREATE INDEX IDX_C100F0D4365BF48 ON annonce_recherche (sous_categorie_id)');
        $this->addSql('ALTER TABLE annonce_trouve ADD sous_categorie_id INT NOT NULL');
        $this->addSql('ALTER TABLE annonce_trouve ADD CONSTRAINT FK_B706588C365BF48 FOREIGN KEY (sous_categorie_id) REFERENCES sous_categorie (id)');
        $this->addSql('CREATE INDEX IDX_B706588C365BF48 ON annonce_trouve (sous_categorie_id)');
        $this->addSql('ALTER TABLE transaction CHANGE statut statut enum( \'En attente de paiement\', \'En attente de validation\',\'Validé\')');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE annonce_recherche DROP FOREIGN KEY FK_C100F0D4365BF48');
        $this->addSql('ALTER TABLE annonce_trouve DROP FOREIGN KEY FK_B706588C365BF48');
        $this->addSql('ALTER TABLE sous_categorie DROP FOREIGN KEY FK_52743D7BBCF5E72D');
        $this->addSql('DROP TABLE categorie');
        $this->addSql('DROP TABLE sous_categorie');
        $this->addSql('DROP INDEX IDX_C100F0D4365BF48 ON annonce_recherche');
        $this->addSql('ALTER TABLE annonce_recherche DROP sous_categorie_id');
        $this->addSql('DROP INDEX IDX_B706588C365BF48 ON annonce_trouve');
        $this->addSql('ALTER TABLE annonce_trouve DROP sous_categorie_id');
        $this->addSql('ALTER TABLE transaction CHANGE statut statut VARCHAR(255) DEFAULT NULL');
    }
}
