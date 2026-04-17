<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230324154212 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE annonce_recherche CHANGE pays pays VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE message ADD transaction_id INT NOT NULL');
        $this->addSql('ALTER TABLE message ADD CONSTRAINT FK_B6BD307F2FC0CB0F FOREIGN KEY (transaction_id) REFERENCES transaction (id)');
        $this->addSql('CREATE INDEX IDX_B6BD307F2FC0CB0F ON message (transaction_id)');
        $this->addSql('ALTER TABLE transaction CHANGE statut statut enum( \'En attente de paiement\', \'En attente de validation\',\'Validé\')');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE annonce_recherche CHANGE pays pays VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE message DROP FOREIGN KEY FK_B6BD307F2FC0CB0F');
        $this->addSql('DROP INDEX IDX_B6BD307F2FC0CB0F ON message');
        $this->addSql('ALTER TABLE message DROP transaction_id');
        $this->addSql('ALTER TABLE transaction CHANGE statut statut VARCHAR(255) DEFAULT NULL');
    }
}
