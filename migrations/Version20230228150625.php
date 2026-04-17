<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230228150625 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE transaction DROP INDEX UNIQ_723705D1F87DB9A0, ADD INDEX IDX_723705D1F87DB9A0 (annonce_recherche_id)');
        $this->addSql('ALTER TABLE transaction DROP INDEX UNIQ_723705D1156F550A, ADD INDEX IDX_723705D1156F550A (annonce_trouve_id)');
        $this->addSql('ALTER TABLE transaction CHANGE statut statut enum( \'En attente de paiement\', \'En attente de validation\',\'Validé\')');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE transaction DROP INDEX IDX_723705D1F87DB9A0, ADD UNIQUE INDEX UNIQ_723705D1F87DB9A0 (annonce_recherche_id)');
        $this->addSql('ALTER TABLE transaction DROP INDEX IDX_723705D1156F550A, ADD UNIQUE INDEX UNIQ_723705D1156F550A (annonce_trouve_id)');
        $this->addSql('ALTER TABLE transaction CHANGE statut statut VARCHAR(255) DEFAULT NULL');
    }
}
