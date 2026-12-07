<?php
$db = TestDb::make();
$now = new DateTimeImmutable('2026-03-10 12:00:00');
$futur = TestDb::seance($db, '2026-03-12 20:00:00');
$passee = TestDb::seance($db, '2026-03-09 20:00:00');
$annulee = TestDb::seance($db, '2026-03-15 20:00:00', 'annulee');
$h = new ModifierSeanceHandler($db);

T::check($h->handle($futur, 'Match', '2026-03-12T19:00', '2026-03-12T21:00', 'Salle B', $now)['ok'], 'modification d\'une séance à venir');
T::check($h->find($futur)['lieu'] === 'Salle B' && $h->find($futur)['debut'] === '2026-03-12 19:00:00', 'valeurs bien enregistrées');
T::check($h->handle($passee, 'X', '2026-03-12T19:00', '2026-03-12T21:00', 'Y', $now)['ok'] === false, 'séance déjà commencée => refus');
T::check($h->handle($annulee, 'X', '2026-03-16T19:00', '2026-03-16T21:00', 'Y', $now)['ok'] === false, 'séance annulée => refus');
T::check($h->handle($futur, 'X', '2026-03-12T21:00', '2026-03-12T19:00', 'Y', $now)['ok'] === false, 'fin avant début => refus');
T::check($h->handle(999, 'X', '2026-03-12T19:00', '2026-03-12T21:00', 'Y', $now)['ok'] === false, 'séance inexistante => refus');

// ---- type et entraîneur conservés / modifiés
$coachM = TestDb::membre($db, 'Coach Modif', 'coach');
$idT = TestDb::seance($db, '2027-05-01 20:00:00', 'prevue', 'Avec coach', 'physique', $coachM);
$hm = new ModifierSeanceHandler($db);
T::check($hm->handle($idT, 'Avec coach', '2027-05-01T20:00', '2027-05-01T22:00', 'Gymnase', new DateTimeImmutable('2027-04-01'))['ok'], 'modification sans type ni entraîneur dans le formulaire');
T::check($db->query("SELECT type || '/' || entraineur_id FROM seance WHERE id = $idT")->fetchColumn() === "physique/$coachM", 'type et entraîneur conservés');
T::check($hm->handle($idT, 'Avec coach', '2027-05-01T20:00', '2027-05-01T22:00', 'Gymnase', new DateTimeImmutable('2027-04-01'), 'match', '')['ok'] && $db->query("SELECT type FROM seance WHERE id = $idT")->fetchColumn() === 'match' && $db->query("SELECT entraineur_id FROM seance WHERE id = $idT")->fetchColumn() === null, 'type changé et entraîneur retiré');
