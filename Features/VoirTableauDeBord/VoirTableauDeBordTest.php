<?php
$db = TestDb::make();
$admin = ['id' => TestDb::membre($db, 'Admin', 'admin'), 'nom' => 'Admin', 'role' => 'admin'];
$a = TestDb::membre($db, 'Alice');
$b = TestDb::membre($db, 'Bob');
TestDb::membre($db, 'Inactif', 'membre', 0);
TestDb::membre($db, 'Coach', 'coach');
$now = new DateTimeImmutable('2026-12-07 09:30:00');
$h = new VoirTableauDeBordHandler($db);

$d = $h->handle($admin, $now);
T::check($d['joueurs'] === 2, 'joueurs = membres actifs avec le rôle membre (ni inactif, ni coach, ni admin)');
T::check($d['a_venir'] === 0 && $d['prochaine'] === null && $d['taux'] === null, 'club vide : zéros, pas de prochaine séance, taux inconnu');
T::check(str_contains(VoirTableauDeBordView::render(TestDb::ctx($db, $admin), $d), 'Aucune séance planifiée'), 'état vide affiché');

// COHÉRENCE : une séance créée apparaît au calendrier ET dans les statistiques
$r = (new CreerSeanceHandler($db))->handle('Match test', '2026-12-10T20:00', '2026-12-10T22:00', 'Gymnase', $now);
T::check($r['ok'], 'séance créée');
$d = $h->handle($admin, $now);
T::check($d['a_venir'] === 1 && $d['prochaine']['titre'] === 'Match test', 'la séance créée est comptée et devient la prochaine');
$cal = Router::dispatch(TestDb::ctx($db, $admin, get: ['p' => 'calendrier', 'm' => '2026-12']), 'calendrier')->body;
T::check(str_contains($cal, 'Match test'), 'la même séance est visible au calendrier');
$dash = Router::dispatch(TestDb::ctx($db, $admin, '2026-12-07 09:30:00'), 'tableau-de-bord')->body;
T::check(str_contains($dash, 'Match test') && str_contains($dash, 'J-3'), 'tableau de bord : prochaine séance + compte à rebours');

// Un pointage modifie le taux global
$p1 = TestDb::seance($db, '2026-12-01 20:00:00');
$db->exec("INSERT INTO presence (membre_id,seance_id,reponse,reponse_le,presence_reelle) VALUES ($a,$p1,'present','x','present'), ($b,$p1,'present','x','absent')");
$d = $h->handle($admin, $now);
T::check($d['taux'] === 50 && count($d['dernieres']) === 1 && (int)$d['dernieres'][0]['nb_la'] === 1, 'taux global = 1 présent sur 2 (50 %), dernière séance listée');
T::check($d['mon_taux'] === null, 'pas de "ma présence" pour un admin');
$joueur = $h->handle(['id' => $a, 'nom' => 'Alice', 'role' => 'membre'], $now);
T::check($joueur['mon_taux']['taux'] === 100 && count($joueur['a_repondre']) === 1, 'joueur : son taux et la séance à laquelle répondre');
T::check(Statistiques::tauxMembre($db, $a, $now) === $joueur['mon_taux'], 'même valeur que Mes présences (source unique)');

// Séance annulée : ni comptée ni prochaine
$an = TestDb::seance($db, '2026-12-08 20:00:00', 'annulee');
T::check($h->handle($admin, $now)['a_venir'] === 1, 'une séance annulée n\'est pas comptée');
