<?php
$db = TestDb::make();
$now = new DateTimeImmutable('2026-12-07 09:30:00');
$a = TestDb::membre($db, 'Alice', 'membre', 1, 'x', 'libero', 6);
$coach = TestDb::membre($db, 'Coach', 'coach');
$s1 = TestDb::seance($db, '2026-12-01 20:00:00');
$s2 = TestDb::seance($db, '2026-12-03 20:00:00');
$s3 = TestDb::seance($db, '2026-12-10 20:00:00');
$db->exec("INSERT INTO presence (membre_id,seance_id,reponse,reponse_le,presence_reelle) VALUES ($a,$s1,'present','x','retard'), ($a,$s2,'present','x','absent'), ($a,$s3,'present','x',NULL)");
$h = new VoirFicheJoueurHandler($db);
$d = $h->handle($a, $now);
T::check($d['joueur']['poste'] === 'libero' && $d['stats']['taux'] === 50 && count($d['historique']) === 2, 'fiche : poste, taux 50 % (1 présent/retard sur 2), historique des 2 séances pointées');
T::check($d['historique'][0]['presence_reelle'] === 'absent', 'historique du plus récent au plus ancien');
T::check($h->handle($coach, $now) === null && $h->handle(999, $now) === null, 'seuls les joueurs ont une fiche');
$html = Router::dispatch(TestDb::ctx($db, ['id' => $coach, 'nom' => 'Coach', 'role' => 'coach'], '2026-12-07 09:30:00', [], ['id' => $a]), 'joueur')->body;
T::check(str_contains($html, 'Alice') && str_contains($html, 'alice') && str_contains($html, '#6'), 'page : nom, e-mail visible pour un coach, numéro');
$htmlM = Router::dispatch(TestDb::ctx($db, ['id' => 5, 'nom' => 'Autre', 'role' => 'membre'], '2026-12-07 09:30:00', [], ['id' => $a]), 'joueur')->body;
T::check(!str_contains($htmlM, '@') || !str_contains($htmlM, 'alice'), 'e-mail masqué pour un simple joueur');
T::check(Router::dispatch(TestDb::ctx($db, ['id' => $a, 'nom' => 'Alice', 'role' => 'membre'], '2026-12-07', [], ['id' => 999]), 'joueur')->status === 404, 'joueur inconnu : 404');
