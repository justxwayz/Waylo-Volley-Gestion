<?php
$db = TestDb::make();
$a = TestDb::membre($db, 'Alice');
$now = new DateTimeImmutable('2026-12-07 09:30:00');
$p1 = TestDb::seance($db, '2026-12-01 20:00:00', 'prevue', 'Passée technique', 'technique');
$p2 = TestDb::seance($db, '2026-11-25 20:00:00', 'prevue', 'Passée match', 'match');
$f1 = TestDb::seance($db, '2026-12-09 20:00:00', 'prevue', 'Future physique', 'physique');
$f2 = TestDb::seance($db, '2026-12-11 20:00:00', 'annulee', 'Future annulée', 'jeu');
$db->exec("INSERT INTO presence (membre_id,seance_id,reponse,reponse_le,presence_reelle) VALUES ($a,$p1,'present','x','retard'), ($a,$f1,'present','x',NULL)");
$h = new ListerSeancesHandler($db);

$d = $h->handle('a_venir', '', 1, $now, $a);
T::check(array_column($d['seances'], 'titre') === ['Future physique', 'Future annulée'], 'à venir : ordre chronologique, annulées incluses');
T::check($h->handle('passees', '', 1, $now, $a)['seances'][0]['titre'] === 'Passée technique', 'passées : la plus récente d\'abord');
T::check($h->handle('toutes', '', 1, $now, $a)['total'] === 4, 'toutes : 4 séances');
T::check(array_column($h->handle('toutes', 'match', 1, $now, $a)['seances'], 'titre') === ['Passée match'], 'filtre par type');
T::check($h->handle('nimporte', 'bidon', 1, $now, $a)['quand'] === 'a_venir' && $h->handle('x', 'bidon', 1, $now, $a)['type'] === '', 'paramètres invalides => valeurs par défaut');
$pass = $h->handle('passees', '', 1, $now, $a)['seances'][0];
T::check((int)$pass['nb_la'] === 1 && $pass['ma_presence'] === 'retard', 'participation constatée de la séance passée');
for ($i = 0; $i < 20; $i++) {
    TestDb::seance($db, '2027-01-' . sprintf('%02d', $i + 1) . ' 20:00:00');
}
$p2e = $h->handle('a_venir', '', 2, $now, $a);
T::check($p2e['pages'] === 2 && count($p2e['seances']) === 22 - ListerSeancesHandler::PAR_PAGE && $h->handle('a_venir', '', 99, $now, $a)['page'] === 2, 'pagination, page hors limites ramenée');

// COHÉRENCE : une séance créée via le formulaire apparaît ici ET au calendrier
$admin = ['id' => TestDb::membre($db, 'Admin', 'admin'), 'nom' => 'Admin', 'role' => 'admin'];
(new CreerSeanceHandler($db))->handle('Séance toute neuve', '2026-12-08T20:00', '2026-12-08T22:00', 'Gymnase', $now, 'jeu');
$liste = Router::dispatch(TestDb::ctx($db, $admin, '2026-12-07 09:30:00'), 'seances')->body;
$cal = Router::dispatch(TestDb::ctx($db, $admin, '2026-12-07 09:30:00', [], ['m' => '2026-12']), 'calendrier')->body;
T::check(str_contains($liste, 'Séance toute neuve') && str_contains($cal, 'Séance toute neuve'), 'la séance créée est visible dans la liste ET dans le calendrier');
