<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260701234707 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE assurance (id INT AUTO_INCREMENT NOT NULL, vehicule_id INT DEFAULT NULL, INDEX IDX_386829AE4A4A3511 (vehicule_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE chauffeurs (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, prenom VARCHAR(150) NOT NULL, telephone VARCHAR(30) NOT NULL, email VARCHAR(180) DEFAULT NULL, adresse VARCHAR(255) DEFAULT NULL, date_naissance DATE DEFAULT NULL, numero_permis VARCHAR(100) NOT NULL, date_expiration_permis DATE NOT NULL, categorie_permis VARCHAR(20) NOT NULL, date_embauche DATE NOT NULL, salaire_journalier DOUBLE PRECISION NOT NULL, photo VARCHAR(255) DEFAULT NULL, piece_identite VARCHAR(255) DEFAULT NULL, observations LONGTEXT DEFAULT NULL, actif TINYINT NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE clients (id INT AUTO_INCREMENT NOT NULL, type_client VARCHAR(255) NOT NULL, nom VARCHAR(100) NOT NULL, prenom VARCHAR(150) DEFAULT NULL, raison_sociale VARCHAR(180) DEFAULT NULL, telephone VARCHAR(30) NOT NULL, email VARCHAR(180) DEFAULT NULL, adresse VARCHAR(255) DEFAULT NULL, ville VARCHAR(100) DEFAULT NULL, pays VARCHAR(100) DEFAULT NULL, numero_piece VARCHAR(100) DEFAULT NULL, numero_permis VARCHAR(100) DEFAULT NULL, observations LONGTEXT DEFAULT NULL, actif TINYINT NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE contrat_chauffeur (id INT AUTO_INCREMENT NOT NULL, date_debut DATE NOT NULL, date_fin DATE DEFAULT NULL, principal TINYINT NOT NULL, observations LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, contrat_id INT NOT NULL, chauffeur_id INT NOT NULL, INDEX IDX_D7A000481823061F (contrat_id), INDEX IDX_D7A0004885C0B3BE (chauffeur_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE contrats (id INT AUTO_INCREMENT NOT NULL, numero VARCHAR(30) NOT NULL, date_contrat DATE NOT NULL, date_depart DATE NOT NULL, date_retour_prevue DATE NOT NULL, date_retour_effective DATE DEFAULT NULL, km_depart INT NOT NULL, km_retour INT DEFAULT NULL, prix_journalier DOUBLE PRECISION NOT NULL, nombre_jours INT NOT NULL, montant_ht DOUBLE PRECISION NOT NULL, remise DOUBLE PRECISION NOT NULL, tva DOUBLE PRECISION NOT NULL, montant_ttc DOUBLE PRECISION NOT NULL, caution DOUBLE PRECISION NOT NULL, montant_paye DOUBLE PRECISION NOT NULL, reste_apayer DOUBLE PRECISION NOT NULL, statut VARCHAR(255) NOT NULL, observations LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, client_id INT NOT NULL, vehicule_id INT NOT NULL, UNIQUE INDEX UNIQ_7268396CF55AE19E (numero), INDEX IDX_7268396C19EB6921 (client_id), INDEX IDX_7268396C4A4A3511 (vehicule_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE depense (id INT AUTO_INCREMENT NOT NULL, montant DOUBLE PRECISION NOT NULL, vehicule_id INT DEFAULT NULL, INDEX IDX_340597574A4A3511 (vehicule_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE marque (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, pays VARCHAR(100) DEFAULT NULL, logo VARCHAR(255) DEFAULT NULL, description VARCHAR(255) DEFAULT NULL, actif TINYINT NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE modeles (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(120) NOT NULL, categorie VARCHAR(255) NOT NULL, nombre_places INT NOT NULL, carburant VARCHAR(255) NOT NULL, boite_vitesse VARCHAR(255) NOT NULL, capacite_reservoir DOUBLE PRECISION DEFAULT NULL, consommation_moyenne DOUBLE PRECISION DEFAULT NULL, charge_utile DOUBLE PRECISION DEFAULT NULL, poids DOUBLE PRECISION DEFAULT NULL, photo VARCHAR(255) DEFAULT NULL, description LONGTEXT DEFAULT NULL, actif TINYINT NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, marque_id INT NOT NULL, INDEX IDX_7EAE14484827B9B2 (marque_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE paiement (id INT AUTO_INCREMENT NOT NULL, montant DOUBLE PRECISION NOT NULL, contrat_id INT DEFAULT NULL, INDEX IDX_B1DC7A1E1823061F (contrat_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE presence_chauffeur (id INT AUTO_INCREMENT NOT NULL, date_presence DATE NOT NULL, present TINYINT NOT NULL, montant_jour DOUBLE PRECISION DEFAULT NULL, observation VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, chauffeur_id INT NOT NULL, INDEX IDX_3A57E80E85C0B3BE (chauffeur_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE salaire_chauffeur (id INT AUTO_INCREMENT NOT NULL, periode DATE NOT NULL, jours_travailles INT NOT NULL, montant DOUBLE PRECISION NOT NULL, prime DOUBLE PRECISION DEFAULT NULL, retenue DOUBLE PRECISION DEFAULT NULL, net_apayer DOUBLE PRECISION DEFAULT NULL, observation LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, chauffeur_id INT NOT NULL, INDEX IDX_EDD4B17085C0B3BE (chauffeur_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE vehicules (id INT AUTO_INCREMENT NOT NULL, immatriculation VARCHAR(50) NOT NULL, numero_chassis VARCHAR(100) NOT NULL, numero_moteur VARCHAR(100) DEFAULT NULL, couleur VARCHAR(50) NOT NULL, kilometrage INT NOT NULL, date_acquisition DATE NOT NULL, prix_achat DOUBLE PRECISION NOT NULL, tarif_jour DOUBLE PRECISION NOT NULL, tarif_semaine DOUBLE PRECISION NOT NULL, tarif_mois DOUBLE PRECISION NOT NULL, caution DOUBLE PRECISION NOT NULL, statut VARCHAR(255) NOT NULL, photo VARCHAR(255) DEFAULT NULL, observations LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, modele_id INT NOT NULL, UNIQUE INDEX UNIQ_78218C2DBE73422E (immatriculation), UNIQUE INDEX UNIQ_78218C2DF39D6D7E (numero_chassis), INDEX IDX_78218C2DAC14B70A (modele_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE visite_technique (id INT AUTO_INCREMENT NOT NULL, vehicule_id INT DEFAULT NULL, INDEX IDX_348A54D74A4A3511 (vehicule_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE assurance ADD CONSTRAINT FK_386829AE4A4A3511 FOREIGN KEY (vehicule_id) REFERENCES vehicules (id)');
        $this->addSql('ALTER TABLE contrat_chauffeur ADD CONSTRAINT FK_D7A000481823061F FOREIGN KEY (contrat_id) REFERENCES contrats (id)');
        $this->addSql('ALTER TABLE contrat_chauffeur ADD CONSTRAINT FK_D7A0004885C0B3BE FOREIGN KEY (chauffeur_id) REFERENCES chauffeurs (id)');
        $this->addSql('ALTER TABLE contrats ADD CONSTRAINT FK_7268396C19EB6921 FOREIGN KEY (client_id) REFERENCES clients (id)');
        $this->addSql('ALTER TABLE contrats ADD CONSTRAINT FK_7268396C4A4A3511 FOREIGN KEY (vehicule_id) REFERENCES vehicules (id)');
        $this->addSql('ALTER TABLE depense ADD CONSTRAINT FK_340597574A4A3511 FOREIGN KEY (vehicule_id) REFERENCES vehicules (id)');
        $this->addSql('ALTER TABLE modeles ADD CONSTRAINT FK_7EAE14484827B9B2 FOREIGN KEY (marque_id) REFERENCES marque (id)');
        $this->addSql('ALTER TABLE paiement ADD CONSTRAINT FK_B1DC7A1E1823061F FOREIGN KEY (contrat_id) REFERENCES contrats (id)');
        $this->addSql('ALTER TABLE presence_chauffeur ADD CONSTRAINT FK_3A57E80E85C0B3BE FOREIGN KEY (chauffeur_id) REFERENCES chauffeurs (id)');
        $this->addSql('ALTER TABLE salaire_chauffeur ADD CONSTRAINT FK_EDD4B17085C0B3BE FOREIGN KEY (chauffeur_id) REFERENCES chauffeurs (id)');
        $this->addSql('ALTER TABLE vehicules ADD CONSTRAINT FK_78218C2DAC14B70A FOREIGN KEY (modele_id) REFERENCES modeles (id)');
        $this->addSql('ALTER TABLE visite_technique ADD CONSTRAINT FK_348A54D74A4A3511 FOREIGN KEY (vehicule_id) REFERENCES vehicules (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE assurance DROP FOREIGN KEY FK_386829AE4A4A3511');
        $this->addSql('ALTER TABLE contrat_chauffeur DROP FOREIGN KEY FK_D7A000481823061F');
        $this->addSql('ALTER TABLE contrat_chauffeur DROP FOREIGN KEY FK_D7A0004885C0B3BE');
        $this->addSql('ALTER TABLE contrats DROP FOREIGN KEY FK_7268396C19EB6921');
        $this->addSql('ALTER TABLE contrats DROP FOREIGN KEY FK_7268396C4A4A3511');
        $this->addSql('ALTER TABLE depense DROP FOREIGN KEY FK_340597574A4A3511');
        $this->addSql('ALTER TABLE modeles DROP FOREIGN KEY FK_7EAE14484827B9B2');
        $this->addSql('ALTER TABLE paiement DROP FOREIGN KEY FK_B1DC7A1E1823061F');
        $this->addSql('ALTER TABLE presence_chauffeur DROP FOREIGN KEY FK_3A57E80E85C0B3BE');
        $this->addSql('ALTER TABLE salaire_chauffeur DROP FOREIGN KEY FK_EDD4B17085C0B3BE');
        $this->addSql('ALTER TABLE vehicules DROP FOREIGN KEY FK_78218C2DAC14B70A');
        $this->addSql('ALTER TABLE visite_technique DROP FOREIGN KEY FK_348A54D74A4A3511');
        $this->addSql('DROP TABLE assurance');
        $this->addSql('DROP TABLE chauffeurs');
        $this->addSql('DROP TABLE clients');
        $this->addSql('DROP TABLE contrat_chauffeur');
        $this->addSql('DROP TABLE contrats');
        $this->addSql('DROP TABLE depense');
        $this->addSql('DROP TABLE marque');
        $this->addSql('DROP TABLE modeles');
        $this->addSql('DROP TABLE paiement');
        $this->addSql('DROP TABLE presence_chauffeur');
        $this->addSql('DROP TABLE salaire_chauffeur');
        $this->addSql('DROP TABLE vehicules');
        $this->addSql('DROP TABLE visite_technique');
    }
}
