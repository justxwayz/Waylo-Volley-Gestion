<?php
$db = TestDb::make();
$m = TestDb::membre($db, 'Lea');
$maillot = TestDb::produit($db, 'Maillot', 3500, 3);
$rupture = TestDb::produit($db, 'Gourde', 800, 0);
$retire = TestDb::produit($db, 'Ancien', 1000, 5, 'vetement', 0);
$h = new AjouterAuPanierHandler($db);
$api = new CommandeApi($db);

T::check($h->handle($m, $maillot, 2)['ok'] && $api->quantiteDansPanier($m, $maillot) === 2, 'ajout de 2 maillots');
T::check($h->handle($m, $maillot, 1)['ok'] && $api->quantiteDansPanier($m, $maillot) === 3, 'ajout cumulé : 3 au total');
T::check(!$h->handle($m, $maillot, 1)['ok'] && $api->quantiteDansPanier($m, $maillot) === 3, 'refusé au-delà du stock (3)');
T::check(!$h->handle($m, $rupture, 1)['ok'], 'article en rupture refusé');
T::check(!$h->handle($m, $retire, 1)['ok'], 'article retiré de la vente refusé');
T::check(!$h->handle($m, 999, 1)['ok'], 'article inconnu refusé');
T::check(!$h->handle($m, $maillot, 0)['ok'] && !$h->handle($m, $maillot, 11)['ok'], 'quantité hors 1..10 refusée');
$autre = TestDb::membre($db, 'Hugo');
T::check($api->quantiteDansPanier($autre, $maillot) === 0, 'le panier est personnel');
$rep = Router::dispatch(TestDb::ctx($db, ['id' => $autre, 'nom' => 'Hugo', 'role' => 'membre'], '2026-03-10 12:00:00', ['csrf' => 'x', 'produit' => $maillot]), 'boutique/ajouter');
T::check($rep->status === 400, 'POST sans jeton CSRF valide refusé');
