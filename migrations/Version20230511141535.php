<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230511141535 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE message ADD statut TINYINT(1) DEFAULT NULL');
        $this->addSql('ALTER TABLE transaction CHANGE statut statut enum( \'En attente de paiement\', \'En attente de validation\',\'Validé\',\'Archivé\')');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE message DROP statut');
        $this->addSql('ALTER TABLE transaction CHANGE statut statut VARCHAR(255) DEFAULT NULL');
    }
}
