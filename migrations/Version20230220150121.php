<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230220150121 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        // $this->addSql('ALTER TABLE transaction ADD id_user_id INT NOT NULL, CHANGE statut statut enum( \'En attente de paiement\', \'En attente de validation\',\'Validé\')');
        $this->addSql('ALTER TABLE transaction ADD CONSTRAINT FK_723705D179F37AE5 FOREIGN KEY (id_user_id) REFERENCES user (id)');
        $this->addSql('CREATE INDEX IDX_723705D179F37AE5 ON transaction (id_user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE transaction DROP FOREIGN KEY FK_723705D179F37AE5');
        $this->addSql('DROP INDEX IDX_723705D179F37AE5 ON transaction');
        $this->addSql('ALTER TABLE transaction DROP id_user_id, CHANGE statut statut VARCHAR(255) DEFAULT NULL');
    }
}
