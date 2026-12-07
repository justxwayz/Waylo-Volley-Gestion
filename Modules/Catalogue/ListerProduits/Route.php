<?php
return [
    'boutique' => [
        'role' => 'membre',
        'menu' => ['label' => 'Boutique', 'ordre' => 20, 'groupe' => 'Boutique', 'icone' => 'maillot'],
        'run' => function (Context $c): Response {
            $d = (new ListerProduitsHandler($c->db))->handle((string)($c->get['categorie'] ?? ''));
            $actions = Roles::atteint($c->user()['role'], 'admin') ? Ui::bouton('Nouveau produit', 'primaire', '?p=boutique/produit/creer', 'plus') : '';
            return Response::html(Layout::page($c, 'Boutique', ListerProduitsView::render($c, $d), ['surtitre' => 'Merch du club', 'actions' => $actions]));
        },
    ],
];
