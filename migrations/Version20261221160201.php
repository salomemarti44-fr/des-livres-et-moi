<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261221160201 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE amitie (id INT AUTO_INCREMENT NOT NULL, statut VARCHAR(255) NOT NULL, date_demande DATETIME NOT NULL, demandeur_id INT NOT NULL, destinataire_id INT NOT NULL, UNIQUE INDEX UNIQ_AMITIE_DEMANDEUR_DESTINATAIRE (demandeur_id, destinataire_id), INDEX IDX_8FF9F39C95A6EE59 (demandeur_id), INDEX IDX_8FF9F39CA4F84F6E (destinataire_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE exemplaire (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, auteur VARCHAR(255) NOT NULL, maison_edition VARCHAR(255) NOT NULL, date_parution DATE NOT NULL, isbn VARCHAR(17) NOT NULL, resume LONGTEXT NOT NULL, couverture VARCHAR(500) DEFAULT NULL, statut VARCHAR(255) NOT NULL, proprietaire_id INT NOT NULL, INDEX IDX_5EF83C9276C50E4A (proprietaire_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE pret (id INT AUTO_INCREMENT NOT NULL, date_debut DATE NOT NULL, date_retour_prevue DATE NOT NULL, date_fin DATE DEFAULT NULL, exemplaire_id INT NOT NULL, emprunteur_id INT NOT NULL, INDEX IDX_52ECE9795843AA21 (exemplaire_id), INDEX IDX_52ECE979F0840037 (emprunteur_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE utilisateur (id INT AUTO_INCREMENT NOT NULL, identifiant VARCHAR(50) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, nom VARCHAR(180) NOT NULL, prenom VARCHAR(180) NOT NULL, email VARCHAR(180) NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_IDENTIFIANT (identifiant), UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE amitie ADD CONSTRAINT FK_8FF9F39C95A6EE59 FOREIGN KEY (demandeur_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE amitie ADD CONSTRAINT FK_8FF9F39CA4F84F6E FOREIGN KEY (destinataire_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE exemplaire ADD CONSTRAINT FK_5EF83C9276C50E4A FOREIGN KEY (proprietaire_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE pret ADD CONSTRAINT FK_52ECE9795843AA21 FOREIGN KEY (exemplaire_id) REFERENCES exemplaire (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE pret ADD CONSTRAINT FK_52ECE979F0840037 FOREIGN KEY (emprunteur_id) REFERENCES utilisateur (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE amitie DROP FOREIGN KEY FK_8FF9F39C95A6EE59');
        $this->addSql('ALTER TABLE amitie DROP FOREIGN KEY FK_8FF9F39CA4F84F6E');
        $this->addSql('ALTER TABLE exemplaire DROP FOREIGN KEY FK_5EF83C9276C50E4A');
        $this->addSql('ALTER TABLE pret DROP FOREIGN KEY FK_52ECE9795843AA21');
        $this->addSql('ALTER TABLE pret DROP FOREIGN KEY FK_52ECE979F0840037');
        $this->addSql('DROP TABLE amitie');
        $this->addSql('DROP TABLE exemplaire');
        $this->addSql('DROP TABLE pret');
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
