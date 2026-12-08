USE volley;

-- Mentions de facture : numérotation continue par année, lieu d'émission, banque débitée, débiteur.
ALTER TABLE facture
  ADD COLUMN annee SMALLINT UNSIGNED NULL AFTER commande_id,
  ADD COLUMN sequence INT UNSIGNED NULL AFTER annee,
  ADD COLUMN lieu VARCHAR(80) NOT NULL DEFAULT 'Lyon',
  ADD COLUMN banque VARCHAR(60) NOT NULL DEFAULT 'Banque simulée',
  ADD COLUMN debiteur VARCHAR(120) NOT NULL DEFAULT '';

-- Reprise de l'existant : séquence = rang chronologique dans l'année, numéro recalculé.
UPDATE facture f
JOIN (SELECT id, YEAR(emise_le) AS a, ROW_NUMBER() OVER (PARTITION BY YEAR(emise_le) ORDER BY emise_le, id) AS r FROM facture) x ON x.id = f.id
SET f.annee = x.a, f.sequence = x.r, f.numero = CONCAT('F-', x.a, '-', LPAD(x.r, 5, '0'));
UPDATE facture f JOIN commande c ON c.id = f.commande_id JOIN membre m ON m.id = c.membre_id SET f.debiteur = m.nom;

ALTER TABLE facture
  MODIFY annee SMALLINT UNSIGNED NOT NULL,
  MODIFY sequence INT UNSIGNED NOT NULL,
  ADD UNIQUE KEY facture_annee_sequence (annee, sequence);
