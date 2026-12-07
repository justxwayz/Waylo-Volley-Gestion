-- À exécuter sur une base existante (sinon : docker compose down -v puis up pour tout recréer)
USE volley;

-- Postes et numéros de maillot
ALTER TABLE membre
  ADD COLUMN poste ENUM('passeur','reception_attaque','central','pointu','libero') NULL AFTER actif,
  ADD COLUMN numero_maillot TINYINT UNSIGNED NULL AFTER poste;

-- Type de séance et entraîneur
ALTER TABLE seance
  ADD COLUMN type ENUM('technique','physique','jeu','match') NOT NULL DEFAULT 'technique' AFTER statut,
  ADD COLUMN entraineur_id INT NULL AFTER type,
  ADD CONSTRAINT fk_seance_entraineur FOREIGN KEY (entraineur_id) REFERENCES membre(id);

-- Présence réelle à 4 statuts (remplace le simple "venu" oui/non)
ALTER TABLE presence ADD COLUMN presence_reelle ENUM('present','retard','absent','excuse') NULL AFTER reponse_le;
UPDATE presence SET presence_reelle = CASE venu WHEN 1 THEN 'present' WHEN 0 THEN 'absent' END WHERE venu IS NOT NULL;
ALTER TABLE presence DROP COLUMN venu;
