CREATE DATABASE IF NOT EXISTS volley CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE volley;

CREATE TABLE membre (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,
  role ENUM('membre','coach','admin') NOT NULL DEFAULT 'membre',
  actif TINYINT(1) NOT NULL DEFAULT 1,
  poste ENUM('passeur','reception_attaque','central','pointu','libero') NULL,
  numero_maillot TINYINT UNSIGNED NULL,
  cree_le DATETIME NOT NULL
) ENGINE=InnoDB;

CREATE TABLE seance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(150) NOT NULL,
  debut DATETIME NOT NULL,
  fin DATETIME NOT NULL,
  lieu VARCHAR(150) NOT NULL,
  statut ENUM('prevue','annulee') NOT NULL DEFAULT 'prevue',
  type ENUM('technique','physique','jeu','match') NOT NULL DEFAULT 'technique',
  entraineur_id INT NULL,
  cree_le DATETIME NOT NULL,
  INDEX idx_seance_debut (debut),
  FOREIGN KEY (entraineur_id) REFERENCES membre(id)
) ENGINE=InnoDB;

CREATE TABLE presence (
  id INT AUTO_INCREMENT PRIMARY KEY,
  membre_id INT NOT NULL,
  seance_id INT NOT NULL,
  reponse ENUM('present','absent','peut_etre') NULL,
  reponse_le DATETIME NULL,
  presence_reelle ENUM('present','retard','absent','excuse') NULL,
  UNIQUE KEY uniq_presence (membre_id, seance_id),
  FOREIGN KEY (membre_id) REFERENCES membre(id),
  FOREIGN KEY (seance_id) REFERENCES seance(id)
) ENGINE=InnoDB;

-- Limitation des tentatives de connexion (par email, y compris pour les emails inconnus)
CREATE TABLE tentative_connexion (
  email VARCHAR(150) NOT NULL PRIMARY KEY,
  echecs INT NOT NULL DEFAULT 0,
  niveau INT NOT NULL DEFAULT 0,
  bloque_jusqu DATETIME NULL,
  maj_le DATETIME NOT NULL
) ENGINE=InnoDB;

-- Événements (tournoi, match, soirée...) avec inscriptions
CREATE TABLE evenement (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(150) NOT NULL,
  description TEXT NULL,
  debut DATETIME NOT NULL,
  fin DATETIME NOT NULL,
  lieu VARCHAR(150) NOT NULL,
  date_limite DATETIME NOT NULL,
  statut ENUM('prevu','annule') NOT NULL DEFAULT 'prevu',
  cree_le DATETIME NOT NULL,
  INDEX idx_evenement_debut (debut)
) ENGINE=InnoDB;

CREATE TABLE inscription_evenement (
  id INT AUTO_INCREMENT PRIMARY KEY,
  membre_id INT NOT NULL,
  evenement_id INT NOT NULL,
  inscrit_le DATETIME NOT NULL,
  UNIQUE KEY uniq_inscription (membre_id, evenement_id),
  FOREIGN KEY (membre_id) REFERENCES membre(id),
  FOREIGN KEY (evenement_id) REFERENCES evenement(id)
) ENGINE=InnoDB;

-- ===== Boutique du club (merchandising) : un groupe de tables par module =====
-- Module Catalogue
CREATE TABLE produit (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(120) NOT NULL,
  description VARCHAR(500) NOT NULL DEFAULT '',
  categorie ENUM('maillot','vetement','equipement','goodies') NOT NULL,
  prix_centimes INT UNSIGNED NOT NULL,
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  actif TINYINT(1) NOT NULL DEFAULT 1,
  cree_le DATETIME NOT NULL
) ENGINE=InnoDB;

-- Module Commande
CREATE TABLE panier_ligne (
  membre_id INT NOT NULL,
  produit_id INT NOT NULL,
  quantite INT UNSIGNED NOT NULL,
  PRIMARY KEY (membre_id, produit_id),
  FOREIGN KEY (membre_id) REFERENCES membre(id),
  FOREIGN KEY (produit_id) REFERENCES produit(id)
) ENGINE=InnoDB;

CREATE TABLE commande (
  id INT AUTO_INCREMENT PRIMARY KEY,
  membre_id INT NOT NULL,
  statut ENUM('en_attente','payee','annulee') NOT NULL DEFAULT 'en_attente',
  total_centimes INT UNSIGNED NOT NULL,
  passee_le DATETIME NOT NULL,
  FOREIGN KEY (membre_id) REFERENCES membre(id)
) ENGINE=InnoDB;

CREATE TABLE commande_ligne (
  id INT AUTO_INCREMENT PRIMARY KEY,
  commande_id INT NOT NULL,
  produit_id INT NOT NULL,
  nom_produit VARCHAR(120) NOT NULL,
  prix_unitaire_centimes INT UNSIGNED NOT NULL,
  quantite INT UNSIGNED NOT NULL,
  FOREIGN KEY (commande_id) REFERENCES commande(id)
) ENGINE=InnoDB;

-- Module Paiement (prestataire simulé : aucune donnée bancaire)
CREATE TABLE paiement (
  id INT AUTO_INCREMENT PRIMARY KEY,
  commande_id INT NOT NULL,
  montant_centimes INT UNSIGNED NOT NULL,
  statut ENUM('accepte','refuse') NOT NULL,
  reference VARCHAR(40) NOT NULL,
  tente_le DATETIME NOT NULL,
  FOREIGN KEY (commande_id) REFERENCES commande(id)
) ENGINE=InnoDB;

-- Module Facturation
CREATE TABLE facture (
  id INT AUTO_INCREMENT PRIMARY KEY,
  commande_id INT NOT NULL UNIQUE,
  annee SMALLINT UNSIGNED NOT NULL,
  sequence INT UNSIGNED NOT NULL,
  numero VARCHAR(20) NOT NULL UNIQUE,
  total_centimes INT UNSIGNED NOT NULL,
  emise_le DATETIME NOT NULL,
  lieu VARCHAR(80) NOT NULL,
  banque VARCHAR(60) NOT NULL,
  debiteur VARCHAR(120) NOT NULL,
  UNIQUE KEY facture_annee_sequence (annee, sequence),
  FOREIGN KEY (commande_id) REFERENCES commande(id)
) ENGINE=InnoDB;
