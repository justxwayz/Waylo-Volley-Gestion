<?php
$db = TestDb::make();
$a = TestDb::membre($db, 'Alice');
$b = TestDb::membre($db, 'Bob');
$c = TestDb::membre($db, 'Chloe');
$d = TestDb::membre($db, 'Dylan');
TestDb::membre($db, 'Inactif', 'membre', 0);
TestDb::membre($db, 'Coach', 'coach');
$now = new DateTimeImmutable('2026-03-12 23:00:00');
$s = TestDb::seance($db, '2026-03-12 20:00:00');
$futur = TestDb::seance($db, '2026-03-30 20:00:00');
$annulee = TestDb::seance($db, '2026-03-11 20:00:00', 'annulee');
$db->exec("INSERT INTO presence (membre_id,seance_id,reponse,reponse_le) VALUES ($a,$s,'present','x'), ($b,$s,'present','x'), ($d,$s,'absent','x')");
$h = new PointerPresenceReelleHandler($db);
$statut = fn($m) => $db->query("SELECT presence_reelle FROM presence WHERE membre_id=$m AND seance_id=$s")->fetchColumn();

$f = $h->formulaire($s);
T::check(array_column($f['joueurs'], 'nom') === ['Alice', 'Bob', 'Chloe', 'Dylan'], 'seuls les joueurs actifs sont pointés (ni inactif, ni coach)');
$sugg = array_column($f['joueurs'], 'suggestion', 'nom');
T::check($sugg === ['Alice' => 'present', 'Bob' => 'present', 'Chloe' => 'absent', 'Dylan' => 'excuse'], 'pré-remplissage : présent => présent, absent annoncé => excusé, sans réponse => absent');

T::check($h->handle($s, [$a => 'present', $b => 'retard', $c => 'present', $d => 'excuse'], $now)['ok'], 'pointage enregistré');
T::check($statut($a) === 'present' && $statut($b) === 'retard', 'présent et en retard');
T::check($statut($c) === 'present', 'Chloé (sans réponse mais venue) : ligne créée');
T::check($db->query("SELECT reponse FROM presence WHERE membre_id=$c AND seance_id=$s")->fetchColumn() === null, 'sa réponse reste vide (non inventée)');
T::check($statut($d) === 'excuse', 'excusé');
T::check((int)$db->query("SELECT COUNT(*) FROM presence WHERE seance_id=$s")->fetchColumn() === 4, 'une ligne par joueur actif');
T::check($h->handle($s, [$a => 'present'], $now)['ok'] && $statut($b) === 'absent' && $statut($d) === 'absent', 'joueur non mentionné => absent ; on peut corriger un pointage');
T::check($h->handle($s, [$a => 'nimporte'], $now)['ok'] === false, 'statut invalide refusé');
T::check($h->handle($futur, [$a => 'present'], $now)['ok'] === false, 'séance pas encore commencée => refusé');
T::check($h->handle($annulee, [$a => 'present'], $now)['ok'] === false, 'séance annulée => refusé');

$coach = TestDb::ctx($db, ['id' => 99, 'nom' => 'Coach', 'role' => 'coach'], '2026-03-12 23:00:00', ['statut' => [$a => 'retard', $b => 'present']], ['id' => $s]);
$coach->post['csrf'] = $coach->session->csrf();
Router::dispatch($coach, 'seance/pointage');
T::check($statut($a) === 'retard' && $statut($b) === 'present', 'route POST (coach) : statuts enregistrés');
$page = Router::dispatch(TestDb::ctx($db, ['id' => 99, 'nom' => 'Coach', 'role' => 'coach'], '2026-03-12 23:00:00', [], ['id' => $s]), 'seance/pointage')->body;
T::check(substr_count($page, 'type="radio"') === 16, 'page : 4 statuts pour chacun des 4 joueurs');
