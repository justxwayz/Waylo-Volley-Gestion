<?php
$db = TestDb::make();
$alice = TestDb::membre($db, 'Alice');
$bob = TestDb::membre($db, 'Bob');
$now = new DateTimeImmutable('2026-03-20 12:00:00');
$s1 = TestDb::seance($db, '2026-03-02 20:00:00');
$s2 = TestDb::seance($db, '2026-03-09 20:00:00');
$s3 = TestDb::seance($db, '2026-03-16 20:00:00', 'annulee');
$s4 = TestDb::seance($db, '2026-03-30 20:00:00');
$s5 = TestDb::seance($db, '2026-03-12 20:00:00');
$s6 = TestDb::seance($db, '2026-03-13 20:00:00');
$ins = $db->prepare('INSERT INTO presence (membre_id,seance_id,reponse,reponse_le,presence_reelle) VALUES (?,?,?,?,?)');
$ins->execute([$alice, $s1, 'present', 'x', 'present']);
$ins->execute([$alice, $s2, 'present', 'x', 'absent']);
$ins->execute([$alice, $s3, 'present', 'x', null]);
$ins->execute([$alice, $s4, 'present', 'x', null]);
$ins->execute([$alice, $s5, 'absent', 'x', 'excuse']);
$ins->execute([$alice, $s6, 'present', 'x', 'retard']);
$ins->execute([$bob, $s1, 'present', 'x', 'present']);

$h = new VoirMesPresencesHandler($db);
$d = $h->handle($alice, $now);
T::check(count($d['lignes']) === 6, 'historique : mes 6 lignes uniquement (pas celles de Bob)');
T::check($d['stats']['etait_la'] === 2 && $d['stats']['absents'] === 1 && $d['stats']['excuses'] === 1, 'présent + retard = 2 ; absent = 1 ; excusé = 1');
T::check($d['stats']['taux'] === 67, 'taux = 2 / (2 + 1) = 67 % (l\'excusé ne compte ni pour ni contre)');
T::check($h->handle(999, $now)['stats']['taux'] === null, 'aucune séance pointée => taux inconnu (pas de division par zéro)');
T::check($d['stats'] === Statistiques::tauxMembre($db, $alice, $now), 'mêmes chiffres que Statistiques (source unique)');
$ctx = TestDb::ctx($db, ['id' => $alice, 'nom' => 'Alice', 'role' => 'membre']);
T::check(str_contains(Router::dispatch($ctx, 'mes-presences')->body, 'Taux de présence'), 'page rendue');
