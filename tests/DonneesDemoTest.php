<?php
require_once __DIR__ . '/../db/demo/DonneesDemo.php';
$db = TestDb::make();
$ajd = new DateTimeImmutable('2026-12-07 10:00:00');
DonneesDemo::charger($db, $ajd);
$n = fn(string $sql) => (int)$db->query($sql)->fetchColumn();
T::check($n("SELECT COUNT(*) FROM membre WHERE role='membre'") >= 10, 'au moins 10 joueurs');
T::check($n("SELECT COUNT(DISTINCT poste) FROM membre WHERE poste IS NOT NULL") === 5, 'les 5 postes sont représentés');
T::check($n("SELECT COUNT(*) FROM membre WHERE role='coach'") >= 2 && $n("SELECT COUNT(*) FROM membre WHERE role='admin'") === 1, 'staff : admin + coachs');
T::check($n("SELECT COUNT(*) FROM seance WHERE debut < '2026-12-07 10:00:00'") > 20 && Statistiques::seancesAVenir($db, $ajd) > 5, 'séances passées et à venir');
T::check($n("SELECT COUNT(DISTINCT presence_reelle) FROM presence WHERE presence_reelle IS NOT NULL") === 4, 'les 4 statuts de présence existent');
T::check($n("SELECT COUNT(*) FROM presence p JOIN seance s ON s.id=p.seance_id WHERE s.debut > '2026-12-07 10:00:00' AND p.presence_reelle IS NOT NULL") === 0, 'aucun pointage dans le futur');
T::check($n("SELECT COUNT(*) FROM seance WHERE statut='annulee'") >= 1, 'une séance annulée');
$t = Statistiques::tauxClub($db, $ajd)['taux'];
T::check($t !== null && $t >= 60 && $t <= 95, 'taux de présence global plausible (' . $t . ' %)');
T::check(Statistiques::prochaineSeance($db, $ajd, 4) !== null, 'une prochaine séance existe');
T::check(count(Statistiques::evenementsAVenir($db, $ajd, 5)) >= 2, 'événements à venir');
T::check(DonneesDemo::generer() === DonneesDemo::generer(), 'génération déterministe');
T::check(file_get_contents(__DIR__ . '/../db/02-seed.sql') === DonneesDemo::sql(), 'db/02-seed.sql est à jour (php db/demo/generer-seed.php)');
