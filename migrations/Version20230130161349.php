<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230130161349 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE transaction (id INT AUTO_INCREMENT NOT NULL, annonce_recherche_id INT DEFAULT NULL, annonce_trouve_id INT DEFAULT NULL, statut enum(\'En attente\', \'En attente de paiement\', \'En attende de validation\',\'Validé\'), date_de_transaction DATETIME NOT NULL, UNIQUE INDEX UNIQ_723705D1F87DB9A0 (annonce_recherche_id), UNIQUE INDEX UNIQ_723705D1156F550A (annonce_trouve_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE transaction ADD CONSTRAINT FK_723705D1F87DB9A0 FOREIGN KEY (annonce_recherche_id) REFERENCES annonce_recherche (id)');
        $this->addSql('ALTER TABLE transaction ADD CONSTRAINT FK_723705D1156F550A FOREIGN KEY (annonce_trouve_id) REFERENCES annonce_trouve (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE transaction DROP FOREIGN KEY FK_723705D1F87DB9A0');
        $this->addSql('ALTER TABLE transaction DROP FOREIGN KEY FK_723705D1156F550A');
        $this->addSql('DROP TABLE transaction');
    }
}
