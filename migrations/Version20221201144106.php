<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20221201144106 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE demandeur_objet DROP FOREIGN KEY FK_C3EDDA4AE86D5C8B');
        $this->addSql('DROP INDEX IDX_C3EDDA4AE86D5C8B ON demandeur_objet');
        $this->addSql('ALTER TABLE demandeur_objet ADD pays VARCHAR(255) NOT NULL, ADD rue VARCHAR(255) NOT NULL, ADD ville VARCHAR(255) NOT NULL, ADD code_postal VARCHAR(255) NOT NULL, DROP id_adresse_id');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE demandeur_objet ADD id_adresse_id INT NOT NULL, DROP pays, DROP rue, DROP ville, DROP code_postal');
        $this->addSql('ALTER TABLE demandeur_objet ADD CONSTRAINT FK_C3EDDA4AE86D5C8B FOREIGN KEY (id_adresse_id) REFERENCES adresse (id)');
        $this->addSql('CREATE INDEX IDX_C3EDDA4AE86D5C8B ON demandeur_objet (id_adresse_id)');
    }
}
