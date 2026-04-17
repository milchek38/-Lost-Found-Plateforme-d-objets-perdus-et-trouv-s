<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20221008145525 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE adresse (id INT AUTO_INCREMENT NOT NULL, pays VARCHAR(255) NOT NULL, rue VARCHAR(255) NOT NULL, ville VARCHAR(255) NOT NULL, code_postal VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE annonce_recherche (id INT AUTO_INCREMENT NOT NULL, demandeur_objet_id INT NOT NULL, adresse_lieu VARCHAR(255) NOT NULL, texte LONGTEXT DEFAULT NULL, photo VARCHAR(255) DEFAULT NULL, maj DATETIME DEFAULT NULL, date_publication DATETIME NOT NULL, prix DOUBLE PRECISION NOT NULL, INDEX IDX_C100F0D4BE207EB5 (demandeur_objet_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE annonce_trouve (id INT AUTO_INCREMENT NOT NULL, trouveur_objet_id INT NOT NULL, adresse_lieu VARCHAR(255) NOT NULL, text LONGTEXT DEFAULT NULL, photo VARCHAR(255) NOT NULL, titre VARCHAR(150) NOT NULL, maj DATETIME DEFAULT NULL, date_publication DATETIME NOT NULL, prix DOUBLE PRECISION NOT NULL, INDEX IDX_B706588C142F58EC (trouveur_objet_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE contact (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, prenom VARCHAR(100) NOT NULL, email VARCHAR(255) NOT NULL, objet VARCHAR(255) NOT NULL, message LONGTEXT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE demandeur_objet (id INT AUTO_INCREMENT NOT NULL, id_adresse_id INT NOT NULL, id_user_id INT NOT NULL, INDEX IDX_C3EDDA4AE86D5C8B (id_adresse_id), UNIQUE INDEX UNIQ_C3EDDA4A79F37AE5 (id_user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE message (id INT AUTO_INCREMENT NOT NULL, id_expediteur_id INT NOT NULL, id_destinataire_id INT NOT NULL, message_date DATETIME NOT NULL, message_titre VARCHAR(100) NOT NULL, message_contenu LONGTEXT NOT NULL, INDEX IDX_B6BD307FAE1B8E04 (id_expediteur_id), INDEX IDX_B6BD307F4DA68CE6 (id_destinataire_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE trouveur_objet (id INT AUTO_INCREMENT NOT NULL, id_adresse_id INT NOT NULL, id_user_id INT NOT NULL, rib VARCHAR(255) NOT NULL, INDEX IDX_22B0EF5BE86D5C8B (id_adresse_id), UNIQUE INDEX UNIQ_22B0EF5B79F37AE5 (id_user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles LONGTEXT NOT NULL COMMENT \'(DC2Type:json)\', password VARCHAR(255) NOT NULL, nom VARCHAR(100) NOT NULL, prenom VARCHAR(100) NOT NULL, pseudo VARCHAR(255) DEFAULT NULL, date_naissance DATE NOT NULL, photo_profil VARCHAR(255) DEFAULT NULL, UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE annonce_recherche ADD CONSTRAINT FK_C100F0D4BE207EB5 FOREIGN KEY (demandeur_objet_id) REFERENCES demandeur_objet (id)');
        $this->addSql('ALTER TABLE annonce_trouve ADD CONSTRAINT FK_B706588C142F58EC FOREIGN KEY (trouveur_objet_id) REFERENCES trouveur_objet (id)');
        $this->addSql('ALTER TABLE demandeur_objet ADD CONSTRAINT FK_C3EDDA4AE86D5C8B FOREIGN KEY (id_adresse_id) REFERENCES adresse (id)');
        $this->addSql('ALTER TABLE demandeur_objet ADD CONSTRAINT FK_C3EDDA4A79F37AE5 FOREIGN KEY (id_user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE message ADD CONSTRAINT FK_B6BD307FAE1B8E04 FOREIGN KEY (id_expediteur_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE message ADD CONSTRAINT FK_B6BD307F4DA68CE6 FOREIGN KEY (id_destinataire_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE trouveur_objet ADD CONSTRAINT FK_22B0EF5BE86D5C8B FOREIGN KEY (id_adresse_id) REFERENCES adresse (id)');
        $this->addSql('ALTER TABLE trouveur_objet ADD CONSTRAINT FK_22B0EF5B79F37AE5 FOREIGN KEY (id_user_id) REFERENCES user (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE annonce_recherche DROP FOREIGN KEY FK_C100F0D4BE207EB5');
        $this->addSql('ALTER TABLE annonce_trouve DROP FOREIGN KEY FK_B706588C142F58EC');
        $this->addSql('ALTER TABLE demandeur_objet DROP FOREIGN KEY FK_C3EDDA4AE86D5C8B');
        $this->addSql('ALTER TABLE demandeur_objet DROP FOREIGN KEY FK_C3EDDA4A79F37AE5');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307FAE1B8E04');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307F4DA68CE6');
        $this->addSql('ALTER TABLE trouveur_objet DROP FOREIGN KEY FK_22B0EF5BE86D5C8B');
        $this->addSql('ALTER TABLE trouveur_objet DROP FOREIGN KEY FK_22B0EF5B79F37AE5');
        $this->addSql('DROP TABLE adresse');
        $this->addSql('DROP TABLE annonce_recherche');
        $this->addSql('DROP TABLE annonce_trouve');
        $this->addSql('DROP TABLE contact');
        $this->addSql('DROP TABLE demandeur_objet');
        $this->addSql('DROP TABLE message');
        $this->addSql('DROP TABLE trouveur_objet');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
