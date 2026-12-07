<?php
$db = TestDb::make();
TestDb::produit($db, 'Maillot domicile', 3500, 10, 'maillot');
TestDb::produit($db, 'Gourde', 800, 0, 'goodies');
TestDb::produit($db, 'Ancien short', 1500, 5, 'vetement', 0);
$h = new ListerProduitsHandler($db);
T::check(count($h->handle('')['produits']) === 2, 'les produits inactifs ne sont pas listés');
T::check(count($h->handle('goodies')['produits']) === 1 && $h->handle('nimporte')['categorie'] === '', 'filtre par catégorie ; catégorie inconnue ignorée');
$m = ['id' => 1, 'nom' => 'M', 'role' => 'membre'];
$html = Router::dispatch(TestDb::ctx($db, $m), 'boutique')->body;
T::check(str_contains($html, 'Maillot domicile') && str_contains($html, '35,00') && str_contains($html, 'Rupture de stock'), 'vitrine : prix et rupture affichés');
T::check(substr_count($html, 'action="?p=boutique/ajouter"') === 1, 'pas de bouton d\'achat sur un produit en rupture');
T::check(Router::dispatch(TestDb::ctx($db, null), 'boutique')->status === 302, 'visiteur redirigé vers la connexion');
