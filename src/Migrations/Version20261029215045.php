<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261029215045 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE consommation_piece (id INT AUTO_INCREMENT NOT NULL, quantite_utilisee INT NOT NULL, intervention_id INT NOT NULL, piece_rechange_id INT NOT NULL, INDEX IDX_C7F201128EAE3863 (intervention_id), INDEX IDX_C7F20112C3E2FA61 (piece_rechange_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE controle_operation (id INT AUTO_INCREMENT NOT NULL, libelle_operation VARCHAR(255) NOT NULL, resultat VARCHAR(40) NOT NULL, commentaire LONGTEXT DEFAULT NULL, intervention_id INT NOT NULL, INDEX IDX_D31C76318EAE3863 (intervention_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE demande_piece (id INT AUTO_INCREMENT NOT NULL, reference VARCHAR(50) NOT NULL, date_demande DATETIME NOT NULL, quantite_demandee INT NOT NULL, statut VARCHAR(40) NOT NULL, date_traitement DATETIME DEFAULT NULL, intervention_id INT NOT NULL, piece_rechange_id INT NOT NULL, demandeur_id INT NOT NULL, UNIQUE INDEX UNIQ_B214880AAEA34913 (reference), INDEX IDX_B214880A8EAE3863 (intervention_id), INDEX IDX_B214880AC3E2FA61 (piece_rechange_id), INDEX IDX_B214880A95A6EE59 (demandeur_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE echeance_maintenance (id INT AUTO_INCREMENT NOT NULL, date_prevue DATE NOT NULL, statut VARCHAR(40) NOT NULL, plan_preventif_id INT NOT NULL, UNIQUE INDEX uniq_plan_date_echeance (plan_preventif_id, date_prevue), INDEX IDX_65B87483576CAFBB (plan_preventif_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE equipement (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(50) NOT NULL, nom VARCHAR(150) NOT NULL, marque VARCHAR(100) DEFAULT NULL, modele VARCHAR(100) DEFAULT NULL, numero_serie VARCHAR(100) DEFAULT NULL, localisation VARCHAR(150) NOT NULL, date_installation DATE DEFAULT NULL, etat VARCHAR(40) NOT NULL, criticite VARCHAR(40) NOT NULL, UNIQUE INDEX UNIQ_B8B4C6F377153098 (code), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE intervention (id INT AUTO_INCREMENT NOT NULL, reference VARCHAR(50) NOT NULL, type VARCHAR(40) NOT NULL, priorite VARCHAR(40) NOT NULL, statut VARCHAR(40) NOT NULL, date_prevue DATETIME NOT NULL, date_debut DATETIME DEFAULT NULL, date_fin DATETIME DEFAULT NULL, date_cloture DATETIME DEFAULT NULL, temps_passe_minutes INT DEFAULT NULL, diagnostic LONGTEXT DEFAULT NULL, cause_probable LONGTEXT DEFAULT NULL, actions_realisees LONGTEXT DEFAULT NULL, commentaire LONGTEXT DEFAULT NULL, equipement_id INT NOT NULL, technicien_id INT DEFAULT NULL, panne_id INT DEFAULT NULL, echeance_maintenance_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_D11814ABAEA34913 (reference), UNIQUE INDEX UNIQ_D11814ABBDBE7C0 (echeance_maintenance_id), INDEX IDX_D11814AB806F0F5C (equipement_id), INDEX IDX_D11814AB13457256 (technicien_id), INDEX IDX_D11814AB65B7B5BD (panne_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE mouvement_stock (id INT AUTO_INCREMENT NOT NULL, type VARCHAR(40) NOT NULL, quantite INT NOT NULL, date_mouvement DATETIME NOT NULL, motif LONGTEXT NOT NULL, piece_rechange_id INT NOT NULL, enregistre_par_id INT NOT NULL, demande_piece_id INT DEFAULT NULL, INDEX IDX_61E2C8EBC3E2FA61 (piece_rechange_id), INDEX IDX_61E2C8EBCB5FDB3E (enregistre_par_id), INDEX IDX_61E2C8EB8256866A (demande_piece_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE notification (id INT AUTO_INCREMENT NOT NULL, message LONGTEXT NOT NULL, type VARCHAR(40) NOT NULL, date_creation DATETIME NOT NULL, date_lecture DATETIME DEFAULT NULL, destinataire_id INT NOT NULL, INDEX IDX_BF5476CAA4F84F6E (destinataire_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE operation_preventive (id INT AUTO_INCREMENT NOT NULL, description LONGTEXT NOT NULL, ordre INT NOT NULL, plan_preventif_id INT NOT NULL, INDEX IDX_B6FF9A8576CAFBB (plan_preventif_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE panne (id INT AUTO_INCREMENT NOT NULL, reference VARCHAR(50) NOT NULL, date_signalement DATETIME NOT NULL, description LONGTEXT NOT NULL, criticite VARCHAR(40) NOT NULL, impact LONGTEXT DEFAULT NULL, debut_arret DATETIME DEFAULT NULL, remise_en_service DATETIME DEFAULT NULL, equipement_id INT NOT NULL, declaree_par_id INT NOT NULL, UNIQUE INDEX UNIQ_3885B260AEA34913 (reference), INDEX IDX_3885B260806F0F5C (equipement_id), INDEX IDX_3885B260464C9D04 (declaree_par_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE piece_rechange (id INT AUTO_INCREMENT NOT NULL, reference VARCHAR(50) NOT NULL, designation VARCHAR(150) NOT NULL, quantite_stock INT NOT NULL, cout_unitaire NUMERIC(10, 3) NOT NULL, UNIQUE INDEX UNIQ_973E1AAAAEA34913 (reference), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE plan_preventif (id INT AUTO_INCREMENT NOT NULL, libelle VARCHAR(150) NOT NULL, frequence_jours INT NOT NULL, duree_estimee_minutes INT NOT NULL, premiere_echeance DATE NOT NULL, actif TINYINT NOT NULL, equipement_id INT NOT NULL, INDEX IDX_85C99D1F806F0F5C (equipement_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE utilisateur (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(120) NOT NULL, email VARCHAR(180) NOT NULL, mot_de_passe_hash VARCHAR(255) NOT NULL, role VARCHAR(40) NOT NULL, actif TINYINT NOT NULL, UNIQUE INDEX UNIQ_1D1C63B3E7927C74 (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE consommation_piece ADD CONSTRAINT FK_C7F201128EAE3863 FOREIGN KEY (intervention_id) REFERENCES intervention (id)');
        $this->addSql('ALTER TABLE consommation_piece ADD CONSTRAINT FK_C7F20112C3E2FA61 FOREIGN KEY (piece_rechange_id) REFERENCES piece_rechange (id)');
        $this->addSql('ALTER TABLE controle_operation ADD CONSTRAINT FK_D31C76318EAE3863 FOREIGN KEY (intervention_id) REFERENCES intervention (id)');
        $this->addSql('ALTER TABLE demande_piece ADD CONSTRAINT FK_B214880A8EAE3863 FOREIGN KEY (intervention_id) REFERENCES intervention (id)');
        $this->addSql('ALTER TABLE demande_piece ADD CONSTRAINT FK_B214880AC3E2FA61 FOREIGN KEY (piece_rechange_id) REFERENCES piece_rechange (id)');
        $this->addSql('ALTER TABLE demande_piece ADD CONSTRAINT FK_B214880A95A6EE59 FOREIGN KEY (demandeur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE echeance_maintenance ADD CONSTRAINT FK_65B87483576CAFBB FOREIGN KEY (plan_preventif_id) REFERENCES plan_preventif (id)');
        $this->addSql('ALTER TABLE intervention ADD CONSTRAINT FK_D11814AB806F0F5C FOREIGN KEY (equipement_id) REFERENCES equipement (id)');
        $this->addSql('ALTER TABLE intervention ADD CONSTRAINT FK_D11814AB13457256 FOREIGN KEY (technicien_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE intervention ADD CONSTRAINT FK_D11814AB65B7B5BD FOREIGN KEY (panne_id) REFERENCES panne (id)');
        $this->addSql('ALTER TABLE intervention ADD CONSTRAINT FK_D11814ABBDBE7C0 FOREIGN KEY (echeance_maintenance_id) REFERENCES echeance_maintenance (id)');
        $this->addSql('ALTER TABLE mouvement_stock ADD CONSTRAINT FK_61E2C8EBC3E2FA61 FOREIGN KEY (piece_rechange_id) REFERENCES piece_rechange (id)');
        $this->addSql('ALTER TABLE mouvement_stock ADD CONSTRAINT FK_61E2C8EBCB5FDB3E FOREIGN KEY (enregistre_par_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE mouvement_stock ADD CONSTRAINT FK_61E2C8EB8256866A FOREIGN KEY (demande_piece_id) REFERENCES demande_piece (id)');
        $this->addSql('ALTER TABLE notification ADD CONSTRAINT FK_BF5476CAA4F84F6E FOREIGN KEY (destinataire_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE operation_preventive ADD CONSTRAINT FK_B6FF9A8576CAFBB FOREIGN KEY (plan_preventif_id) REFERENCES plan_preventif (id)');
        $this->addSql('ALTER TABLE panne ADD CONSTRAINT FK_3885B260806F0F5C FOREIGN KEY (equipement_id) REFERENCES equipement (id)');
        $this->addSql('ALTER TABLE panne ADD CONSTRAINT FK_3885B260464C9D04 FOREIGN KEY (declaree_par_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE plan_preventif ADD CONSTRAINT FK_85C99D1F806F0F5C FOREIGN KEY (equipement_id) REFERENCES equipement (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE consommation_piece DROP FOREIGN KEY FK_C7F201128EAE3863');
        $this->addSql('ALTER TABLE consommation_piece DROP FOREIGN KEY FK_C7F20112C3E2FA61');
        $this->addSql('ALTER TABLE controle_operation DROP FOREIGN KEY FK_D31C76318EAE3863');
        $this->addSql('ALTER TABLE demande_piece DROP FOREIGN KEY FK_B214880A8EAE3863');
        $this->addSql('ALTER TABLE demande_piece DROP FOREIGN KEY FK_B214880AC3E2FA61');
        $this->addSql('ALTER TABLE demande_piece DROP FOREIGN KEY FK_B214880A95A6EE59');
        $this->addSql('ALTER TABLE echeance_maintenance DROP FOREIGN KEY FK_65B87483576CAFBB');
        $this->addSql('ALTER TABLE intervention DROP FOREIGN KEY FK_D11814AB806F0F5C');
        $this->addSql('ALTER TABLE intervention DROP FOREIGN KEY FK_D11814AB13457256');
        $this->addSql('ALTER TABLE intervention DROP FOREIGN KEY FK_D11814AB65B7B5BD');
        $this->addSql('ALTER TABLE intervention DROP FOREIGN KEY FK_D11814ABBDBE7C0');
        $this->addSql('ALTER TABLE mouvement_stock DROP FOREIGN KEY FK_61E2C8EBC3E2FA61');
        $this->addSql('ALTER TABLE mouvement_stock DROP FOREIGN KEY FK_61E2C8EBCB5FDB3E');
        $this->addSql('ALTER TABLE mouvement_stock DROP FOREIGN KEY FK_61E2C8EB8256866A');
        $this->addSql('ALTER TABLE notification DROP FOREIGN KEY FK_BF5476CAA4F84F6E');
        $this->addSql('ALTER TABLE operation_preventive DROP FOREIGN KEY FK_B6FF9A8576CAFBB');
        $this->addSql('ALTER TABLE panne DROP FOREIGN KEY FK_3885B260806F0F5C');
        $this->addSql('ALTER TABLE panne DROP FOREIGN KEY FK_3885B260464C9D04');
        $this->addSql('ALTER TABLE plan_preventif DROP FOREIGN KEY FK_85C99D1F806F0F5C');
        $this->addSql('DROP TABLE consommation_piece');
        $this->addSql('DROP TABLE controle_operation');
        $this->addSql('DROP TABLE demande_piece');
        $this->addSql('DROP TABLE echeance_maintenance');
        $this->addSql('DROP TABLE equipement');
        $this->addSql('DROP TABLE intervention');
        $this->addSql('DROP TABLE mouvement_stock');
        $this->addSql('DROP TABLE notification');
        $this->addSql('DROP TABLE operation_preventive');
        $this->addSql('DROP TABLE panne');
        $this->addSql('DROP TABLE piece_rechange');
        $this->addSql('DROP TABLE plan_preventif');
        $this->addSql('DROP TABLE utilisateur');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
