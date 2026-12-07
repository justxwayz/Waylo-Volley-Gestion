<?php
$db = TestDb::make();
$alice = TestDb::membre($db, 'Alice');
$bob = TestDb::membre($db, 'Bob');
$mars1 = TestDb::seance($db, '2026-03-12 20:00:00');
$mars2 = TestDb::seance($db, '2026-03-31 20:00:00', 'annulee');
$avril = TestDb::seance($db, '2026-04-01 20:00:00');
$evt = TestDb::evenement($db, '2026-03-21 09:00:00', '2026-03-15 23:59:00', 'prevu', 'Tournoi de printemps');
TestDb::evenement($db, '2026-04-04 09:00:00', '2026-04-01 23:59:00', 'prevu', 'Autre mois');
$db->exec("INSERT INTO presence (membre_id,seance_id,reponse,reponse_le) VALUES ($alice,$mars1,'present','2026-03-01 10:00:00'), ($bob,$mars1,'present','2026-03-01 10:00:00'), ($bob,$mars2,'absent','2026-03-01 10:00:00')");
$db->exec("INSERT INTO inscription_evenement (membre_id, evenement_id, inscrit_le) VALUES ($alice, $evt, 'x')");

$h = new VoirCalendrierHandler($db);
$now = new DateTimeImmutable('2026-03-10 12:00:00');
$mars = VoirCalendrierHandler::mois('2026-03', $now);
$d = $h->handle($alice, $mars);
$rows = $d['seances'];
T::check(count($rows) === 3, 'la grille de mars (1er = dimanche) va du 23 fév. au 5 avr. : le 1er avril y figure');
T::check($rows[0]['ma_reponse'] === 'present' && (int)$rows[0]['nb_presents'] === 2, 'ma réponse et nombre de présents');
T::check($rows[1]['ma_reponse'] === null && $rows[1]['statut'] === 'annulee', 'séance annulée visible, sans réponse de ma part');
T::check(count($d['evenements']) === 2 && (int)$d['evenements'][0]['moi'] === 1, 'événements de la grille (mars + le 4 avril), avec mon inscription');
T::check(VoirCalendrierHandler::mois('nimporte', $now)->format('Y-m') === '2026-03', 'mois invalide => mois courant');
T::check(VoirCalendrierHandler::mois('1850-01', $now)->format('Y-m') === '2026-03', 'année hors bornes => mois courant');
[$g1, $g2] = VoirCalendrierHandler::bornesGrille($mars);
T::check($g1->format('Y-m-d') === '2026-02-23' && $g2->format('Y-m-d') === '2026-04-05', 'bornes de la grille : lundi 23/02 -> dimanche 05/04');
[$d1, $d2] = VoirCalendrierHandler::bornesGrille(new DateTimeImmutable('2026-12-01'));
T::check($d1->format('Y-m-d') === '2026-11-30' && $d2->format('Y-m-d') === '2027-01-03', 'décembre 2026 : du lundi 30/11 au dimanche 03/01');

$u = ['id' => $alice, 'nom' => 'Alice', 'role' => 'membre'];
$ctx = TestDb::ctx($db, $u, '2026-03-10 12:00:00', [], ['m' => '2026-03']);
$html = Router::dispatch($ctx, 'calendrier')->body;
T::check(str_contains($html, 'cal-grille') && str_contains($html, 'cal-liste'), 'page : grille + liste');
T::check(str_contains($html, 'Entrainement') && str_contains($html, 'Tournoi de printemps'), 'séances et événements affichés');
T::check(substr_count($html, 'class="cal-case') === 42, 'mars 2026 = 6 semaines x 7 = 42 cases (' . substr_count($html, 'class="cal-case') . ')');
T::check(substr_count($html, 'cal-case hors') === 6 + 5, 'jours des mois voisins affichés en grisé : 6 avant le 1er, 5 après le 31');
T::check(str_contains($html, 'cal-item') && str_contains($html, 'cal-item evt') && str_contains($html, 'cal-item t-technique annulee'), 'indicateurs : séance, événement, annulée');
T::check(preg_match('/aujourdhui" role="gridcell"><span class="cal-num"[^>]*>10</', $html) === 1, 'le jour courant (10) est mis en évidence');
T::check(substr_count($html, 'aujourdhui') === 1, 'un seul jour mis en évidence');
T::check(str_contains($html, 'data-fiche') && str_contains($html, 'fiche-dialog'), 'fiche rapide : données + boîte de dialogue');
T::check(str_contains($html, 'href="?p=calendrier&m=2026-02"') && str_contains($html, 'href="?p=calendrier&m=2026-04"'), 'navigation mois précédent / suivant');
T::check(str_contains($html, '>Aujourd\'hui<'), 'bouton Aujourd\'hui');
$sel = Router::dispatch(TestDb::ctx($db, $u, '2026-03-10 12:00:00', [], ['mois' => '12', 'annee' => '2026']), 'calendrier')->body;
T::check(str_contains($sel, 'Décembre 2026') || str_contains($sel, 'décembre 2026'), 'sélecteurs mois / année');
$fev = Router::dispatch(TestDb::ctx($db, $u, '2026-03-10 12:00:00', [], ['m' => '2026-02']), 'calendrier')->body;
T::check(substr_count($fev, 'class="cal-case') === 35 && str_contains($fev, 'Aucune séance ni événement'), 'février 2026 = 35 cases ; liste mobile : mois vide géré');
T::check(Router::dispatch(TestDb::ctx($db), 'calendrier')->redirect === '?p=connexion', 'non connecté => redirigé vers la connexion');

// Plus de 3 éléments dans une journée : les suivants sont regroupés
foreach ([1, 2, 3, 4] as $k) {
    TestDb::seance($db, '2026-03-20 1' . $k . ':00:00', 'prevue', 'Créneau ' . $k);
}
$plein = Router::dispatch(TestDb::ctx($db, $u, '2026-03-10 12:00:00', [], ['m' => '2026-03']), 'calendrier')->body;
T::check(str_contains($plein, '+1 autre(s)'), 'journée chargée : "+1 autre(s)"');
