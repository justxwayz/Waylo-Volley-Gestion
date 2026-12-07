<?php
$db = TestDb::make();
$h = new CreerSeanceHandler($db);
$now = new DateTimeImmutable('2026-03-10 12:00:00');

$r = $h->handle('Entrainement', '2026-03-12T20:00', '2026-03-12T22:00', 'Gymnase', $now);
T::check($r['ok'] && $r['id'] === 1, 'création valide (format datetime-local)');
T::check($db->query('SELECT statut FROM seance')->fetchColumn() === 'prevue', 'statut initial = prevue');
T::check($h->handle('', '2026-03-12T20:00', '2026-03-12T22:00', 'Gymnase', $now)['ok'] === false, 'titre vide refusé');
T::check($h->handle('X', '2026-03-12T22:00', '2026-03-12T20:00', 'Gymnase', $now)['ok'] === false, 'fin avant début refusée');
T::check($h->handle('X', 'n/importe quoi', '2026-03-12T20:00', 'Gymnase', $now)['ok'] === false, 'date invalide refusée');

$membre = TestDb::ctx($db, ['id' => 9, 'nom' => 'M', 'role' => 'membre']);
T::check(Router::dispatch($membre, 'seance/creer')->status === 403, 'un simple membre ne peut pas accéder (403)');

// ---- type de séance et entraîneur
$coach = TestDb::membre($db, 'Coach Test', 'coach');
$inactif = TestDb::membre($db, 'Coach parti', 'coach', 0);
$joueur = TestDb::membre($db, 'Joueur Test');
$h2 = new CreerSeanceHandler($db);
$r = $h2->handle('Match amical', '2027-02-06T15:00', '2027-02-06T17:00', 'Gymnase', new DateTimeImmutable('2027-01-01'), 'match', $coach);
T::check($r['ok'] && $db->query("SELECT type || '/' || entraineur_id FROM seance WHERE id = " . $r['id'])->fetchColumn() === "match/$coach", 'type et entraîneur enregistrés');
T::check($h2->handle('X', '2027-02-06T15:00', '2027-02-06T17:00', 'G', new DateTimeImmutable('2027-01-01'), 'nimporte')['ok'] === false, 'type inconnu refusé');
T::check($h2->handle('X', '2027-02-06T15:00', '2027-02-06T17:00', 'G', new DateTimeImmutable('2027-01-01'), 'jeu', $joueur)['ok'] === false, 'un simple joueur ne peut pas être entraîneur');
T::check($h2->handle('X', '2027-02-06T15:00', '2027-02-06T17:00', 'G', new DateTimeImmutable('2027-01-01'), 'jeu', $inactif)['ok'] === false, 'un coach désactivé non plus');
$sansCoach = $h2->handle('Libre', '2027-02-07T15:00', '2027-02-07T17:00', 'G', new DateTimeImmutable('2027-01-01'));
T::check($sansCoach['ok'] && $db->query('SELECT entraineur_id FROM seance WHERE id = ' . $sansCoach['id'])->fetchColumn() === null, 'entraîneur facultatif (type par défaut : technique)');
