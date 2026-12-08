<?php
// Mesure du temps de réponse applicatif des pages clés :  php tools/benchmark.php [facteur_echelle]
// Méthode : le code réel de l'application (routeur, handlers, vues) est appelé dans le même processus,
// sur une base SQLite en mémoire remplie avec les données de démonstration (facteur 1) ou multipliées.
// Hors périmètre : réseau, serveur web, latence MySQL. Les chiffres comparent donc les pages entre elles
// et vérifient l'objectif de 0,5 s avec une large marge, ils ne remplacent pas un test sur le serveur réel.
require __DIR__ . '/../tests/bootstrap.php';
require __DIR__ . '/../db/demo/DonneesDemo.php';

$facteur = max(1, (int)($argv[1] ?? 1));
$N = 100;
$now = new DateTimeImmutable('2026-12-07 10:00:00');
$db = TestDb::make();
DonneesDemo::charger($db, $now);

if ($facteur > 1) { // montée en charge : on duplique membres, séances et réponses de présence
    $db->beginTransaction();
    $membres = (int)$db->query("SELECT MAX(id) FROM membre")->fetchColumn();
    $seances = (int)$db->query("SELECT MAX(id) FROM seance")->fetchColumn();
    $hash = password_hash('x', PASSWORD_DEFAULT);
    for ($k = 1; $k < $facteur; $k++) {
        $db->exec("INSERT INTO membre (nom,email,mot_de_passe,role,actif,poste,numero_maillot,cree_le) SELECT nom || '$k', 'c$k' || email, '$hash', role, actif, poste, NULL, cree_le FROM membre WHERE id <= $membres");
        $db->exec("INSERT INTO seance (titre,debut,fin,lieu,statut,type,entraineur_id,cree_le) SELECT titre,debut,fin,lieu,statut,type,entraineur_id,cree_le FROM seance WHERE id <= $seances");
        $dm = $k * $membres; $ds = $k * $seances;
        $db->exec("INSERT INTO presence (membre_id,seance_id,reponse,reponse_le,presence_reelle) SELECT membre_id + $dm, seance_id + $ds, reponse, reponse_le, presence_reelle FROM presence WHERE seance_id <= $seances AND membre_id <= $membres");
    }
    $db->commit();
}

$compte = fn(string $t) => (int)$db->query("SELECT COUNT(*) FROM $t")->fetchColumn();
$admin = (int)$db->query("SELECT id FROM membre WHERE role='admin' LIMIT 1")->fetchColumn();
$joueur = (int)$db->query("SELECT id FROM membre WHERE role='membre' ORDER BY id LIMIT 1")->fetchColumn();
$u = fn(int $id, string $role) => ['id' => $id, 'nom' => 'Bench', 'role' => $role];
$pages = [
    ['tableau-de-bord', $admin, 'admin', []],
    ['calendrier', $joueur, 'membre', []],
    ['seances', $joueur, 'membre', []],
    ['mes-presences', $joueur, 'membre', []],
    ['effectif', $admin, 'admin', []],
    ['membres', $admin, 'admin', []],
    ['boutique', $joueur, 'membre', []],
    ['commandes', $joueur, 'membre', []],
    ['facture', $joueur, 'membre', ['id' => 1]],
];
printf("Données : %d membres, %d séances, %d présences, %d commandes (facteur x%d, %d appels par page)\n\n", $compte('membre'), $compte('seance'), $compte('presence'), $compte('commande'), $facteur, $N);
printf("| Page | Moyenne (ms) | p95 (ms) | Max (ms) | Statut HTTP |\n|---|---|---|---|---|\n");
$pire = 0.0;
foreach ($pages as [$p, $id, $role, $get]) {
    $ctx = fn() => TestDb::ctx($db, $u($id, $role), $now->format('Y-m-d H:i:s'), [], $get);
    Router::dispatch($ctx(), $p); // échauffement (cache du routeur)
    $t = [];
    $statut = 0;
    for ($i = 0; $i < $N; $i++) {
        $c = $ctx();
        $d = hrtime(true);
        $statut = Router::dispatch($c, $p)->status;
        $t[] = (hrtime(true) - $d) / 1e6;
    }
    sort($t);
    $moy = array_sum($t) / count($t);
    $pire = max($pire, $t[count($t) - 1]);
    printf("| %s | %.1f | %.1f | %.1f | %d |\n", $p, $moy, $t[(int)floor(0.95 * (count($t) - 1))], $t[count($t) - 1], $statut);
}
printf("\nPlus long appel mesuré : %.1f ms (objectif : 500 ms).\n", $pire);
exit($pire < 500 ? 0 : 1);
