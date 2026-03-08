<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260308170749 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE atelier (id_atelier INT AUTO_INCREMENT NOT NULL, titre VARCHAR(50) NOT NULL, date_atelier DATE NOT NULL, heure_debut TIME NOT NULL, heure_fin VARCHAR(50) NOT NULL, capacite INT NOT NULL, PRIMARY KEY(id_atelier)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE participer (id_atelier INT NOT NULL, id_client INT NOT NULL, INDEX IDX_EDBE16F83F26B153 (id_atelier), INDEX IDX_EDBE16F8E173B1B8 (id_client), PRIMARY KEY(id_atelier, id_client)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE client (id_client INT AUTO_INCREMENT NOT NULL, nom VARCHAR(50) NOT NULL, prenom VARCHAR(50) NOT NULL, email VARCHAR(100) NOT NULL, telephone VARCHAR(50) NOT NULL, PRIMARY KEY(id_client)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE coaching (id_client INT NOT NULL, Id_coaching INT AUTO_INCREMENT NOT NULL, date_coaching DATE NOT NULL, heure_debut TIME NOT NULL, heure_fin TIME NOT NULL, INDEX IDX_CABE08CEE173B1B8 (id_client), PRIMARY KEY(Id_coaching)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0 (queue_name), INDEX IDX_75EA56E0E3BD61CE (available_at), INDEX IDX_75EA56E016BA31DB (delivered_at), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE participer ADD CONSTRAINT FK_EDBE16F83F26B153 FOREIGN KEY (id_atelier) REFERENCES atelier (id_atelier)');
        $this->addSql('ALTER TABLE participer ADD CONSTRAINT FK_EDBE16F8E173B1B8 FOREIGN KEY (id_client) REFERENCES client (id_client)');
        $this->addSql('ALTER TABLE coaching ADD CONSTRAINT FK_CABE08CEE173B1B8 FOREIGN KEY (id_client) REFERENCES client (id_client) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE participer DROP FOREIGN KEY FK_EDBE16F83F26B153');
        $this->addSql('ALTER TABLE participer DROP FOREIGN KEY FK_EDBE16F8E173B1B8');
        $this->addSql('ALTER TABLE coaching DROP FOREIGN KEY FK_CABE08CEE173B1B8');
        $this->addSql('DROP TABLE atelier');
        $this->addSql('DROP TABLE participer');
        $this->addSql('DROP TABLE client');
        $this->addSql('DROP TABLE coaching');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
