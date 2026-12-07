<?php
$db = TestDb::make();
$h = new CreerProduitHandler($db);
$now = new DateTimeImmutable('2026-03-10 12:00:00');
$ok = fn(array $o = []) => $h->handle($o['n'] ?? 'Maillot domicile', 'Bleu', $o['c'] ?? 'maillot', $o['p'] ?? '35,50', $o['s'] ?? '12', $now);

$r = $ok();
T::check($r['ok'] && $r['id'] === 1, 'création valide');
$p = (new CatalogueApi($db))->produit(1);
T::check($p['prix_centimes'] === 3550 && $p['stock'] === 12 && $p['actif'], 'prix stocké en centimes, produit actif');
T::check(!$ok(['n' => ''])['ok'], 'nom vide refusé');
T::check(!$ok(['c' => 'voiture'])['ok'], 'catégorie inconnue refusée');
T::check(!$ok(['p' => '0'])['ok'] && !$ok(['p' => '-5'])['ok'] && !$ok(['p' => 'abc'])['ok'] && !$ok(['p' => '1,234'])['ok'], 'prix nul, négatif, texte ou à 3 décimales refusés');
T::check(!$ok(['s' => '-1'])['ok'] && !$ok(['s' => '1.5'])['ok'], 'stock négatif ou décimal refusé');
T::check($ok(['s' => '0'])['ok'], 'stock 0 accepté (rupture)');
T::check(Prix::format(3550) === "35,50\u{00A0}€" && Prix::enCentimes('35') === 3500 && Prix::enCentimes('35.5') === 3550, 'formatage et lecture des prix');
$u = fn(string $role) => ['id' => 1, 'nom' => 'X', 'role' => $role];
T::check(Router::dispatch(TestDb::ctx($db, $u('coach')), 'boutique/produit/creer')->status === 403, 'réservé aux admins (403)');
T::check(Router::dispatch(TestDb::ctx($db, $u('admin')), 'boutique/produit/creer')->status === 200, 'admin : formulaire affiché');
$rep = Router::dispatch(TestDb::ctx($db, $u('admin'), '2026-03-10 12:00:00', ['csrf' => 'x', 'nom' => 'Gourde']), 'boutique/produit/creer');
T::check($rep->status === 400 || $rep->status === 422, 'POST sans jeton CSRF valide refusé');
