<?php
$db = TestDb::make();
$lea = TestDb::membre($db, 'Lea');
$hugo = TestDb::membre($db, 'Hugo');
$admin = TestDb::membre($db, 'Boss', 'admin');
$p = TestDb::produit($db, 'Maillot', 3500, 10);
$cmd = new CommandeApi($db);
$ligne = ['produit_id' => $p, 'nom' => 'Maillot', 'prix_centimes' => 3500, 'quantite' => 2, 'stock' => 10, 'sous_total' => 7000];
$now = new DateTimeImmutable('2026-03-10 12:00:00');
$c1 = $cmd->creerCommande($lea, [$ligne], $now);
$h = new GenererFactureHandler($db);
$api = new FacturationApi($db);

T::check(!$api->emettre($c1, $now)['ok'], 'commande non payée : pas de facture');
$cmd->changerStatut($c1, 'payee');
$f = $api->emettre($c1, $now);
T::check($f['ok'] && $f['facture']['numero'] === sprintf('F-2026-%05d', $c1) && (int)$f['facture']['total_centimes'] === 7000, 'facture émise : numéro et total repris de la commande');
$api->emettre($c1, $now->modify('+1 day'));
T::check((int)$db->query('SELECT COUNT(*) FROM facture')->fetchColumn() === 1, 'émission idempotente : une seule facture par commande');
$db->exec("UPDATE produit SET prix_centimes = 9999 WHERE id = $p");
T::check((int)$h->voir($c1, $lea, false, $now)['facture']['total_centimes'] === 7000, 'le prix du catalogue ne change pas la facture');
T::check($h->voir($c1, $lea, false, $now)['ok'] && $h->voir($c1, $admin, true, $now)['ok'], 'visible par son propriétaire et par un admin');
T::check(!$h->voir($c1, $hugo, false, $now)['ok'], 'invisible pour un autre membre');
T::check(!$api->emettre(999, $now)['ok'], 'commande inconnue : refusé');
$html = Router::dispatch(TestDb::ctx($db, ['id' => $lea, 'nom' => 'Lea', 'role' => 'membre'], '2026-03-10 12:00:00', [], ['id' => $c1]), 'facture')->body;
T::check(str_contains($html, 'F-2026-') && str_contains($html, '70,00') && str_contains($html, 'Paiement simulé'), 'page facture : numéro, total, mention de simulation');
T::check(Router::dispatch(TestDb::ctx($db, ['id' => $hugo, 'nom' => 'Hugo', 'role' => 'membre'], '2026-03-10 12:00:00', [], ['id' => $c1]), 'facture')->status === 404, 'facture d\'un autre : 404');
