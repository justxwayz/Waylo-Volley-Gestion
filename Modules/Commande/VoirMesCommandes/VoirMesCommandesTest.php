<?php
$db = TestDb::make();
$a = TestDb::membre($db, 'Lea');
$b = TestDb::membre($db, 'Hugo');
$p = TestDb::produit($db, 'Maillot', 3500, 10);
$api = new CommandeApi($db);
$ligne = ['produit_id' => $p, 'nom' => 'Maillot', 'prix_centimes' => 3500, 'quantite' => 2, 'stock' => 10, 'sous_total' => 7000];
$c1 = $api->creerCommande($a, [$ligne], new DateTimeImmutable('2026-03-01 10:00:00'));
$api->changerStatut($c1, 'payee');
$c2 = $api->creerCommande($a, [$ligne], new DateTimeImmutable('2026-03-05 10:00:00'));
$api->changerStatut($c2, 'annulee');
$api->creerCommande($b, [$ligne], new DateTimeImmutable('2026-03-06 10:00:00'));
$h = new VoirMesCommandesHandler($db);
T::check(count($h->handle($a)) === 1 && $h->handle($a)[0]['id'] === $c1, 'mes commandes : les annulées et celles des autres sont exclues');
T::check($h->handle($a)[0]['total_centimes'] === 7000 && $h->handle($a)[0]['lignes'][0]['quantite'] === 2, 'total et lignes figés dans la commande');
$db->exec("UPDATE produit SET prix_centimes = 9999 WHERE id = $p");
T::check($h->handle($a)[0]['lignes'][0]['prix_centimes'] === 3500, 'changer le prix du catalogue ne modifie pas une commande passée');
$html = Router::dispatch(TestDb::ctx($db, ['id' => $a, 'nom' => 'Lea', 'role' => 'membre']), 'commandes')->body;
T::check(str_contains($html, 'Payée') && str_contains($html, 'p=facture&amp;id=' . $c1), 'commande payée : lien vers la facture');
try { $api->changerStatut($c1, 'inconnu'); T::check(false, 'statut inconnu doit lever une exception'); } catch (InvalidArgumentException $e) { T::check(true, 'statut inconnu refusé'); }
