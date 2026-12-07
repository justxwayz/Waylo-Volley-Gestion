<?php
return [
    'boutique/produit/creer' => [
        'role' => 'admin',
        'menu' => ['label' => 'Nouveau produit', 'ordre' => 34, 'groupe' => 'Gestion', 'icone' => 'plus'],
        'run' => function (Context $c): Response {
            $page = fn(string $html, int $code = 200) => Response::html(Layout::page($c, 'Nouveau produit', $html, ['etroit' => true, 'surtitre' => 'Boutique du club']), $code);
            if (!$c->isPost()) {
                return $page(CreerProduitView::form($c));
            }
            $p = $c->post;
            $r = (new CreerProduitHandler($c->db))->handle($p['nom'] ?? '', $p['description'] ?? '', $p['categorie'] ?? '', $p['prix'] ?? '', $p['stock'] ?? '', $c->now);
            if (!$r['ok']) {
                return $page(CreerProduitView::form($c, $r['erreur'], $p), 422);
            }
            $c->session->flash('Produit ajouté à la boutique.');
            return Response::redirect('?p=boutique');
        },
    ],
];
