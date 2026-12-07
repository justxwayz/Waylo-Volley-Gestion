USE volley;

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
  numero VARCHAR(20) NOT NULL UNIQUE,
  total_centimes INT UNSIGNED NOT NULL,
  emise_le DATETIME NOT NULL,
  FOREIGN KEY (commande_id) REFERENCES commande(id)
) ENGINE=InnoDB;
