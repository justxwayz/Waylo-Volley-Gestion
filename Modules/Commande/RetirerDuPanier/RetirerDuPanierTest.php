<?php
$db = TestDb::make();
$a = TestDb::membre($db, 'Lea');
$b = TestDb::membre($db, 'Hugo');
$p = TestDb::produit($db);
$api = new CommandeApi($db);
$api->fixerQuantite($a, $p, 2);
$api->fixerQuantite($b, $p, 1);
$h = new RetirerDuPanierHandler($db);
T::check($h->handle($a, $p) && $api->quantiteDansPanier($a, $p) === 0, 'article retiré');
T::check($api->quantiteDansPanier($b, $p) === 1, 'le panier d\'un autre membre n\'est pas touché');
T::check(!$h->handle($a, $p), 'retirer un article absent : sans effet');
