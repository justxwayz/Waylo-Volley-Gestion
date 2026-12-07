<?php
return [
    'panier' => [
        'role' => 'membre',
        'menu' => ['label' => 'Mon panier', 'ordre' => 21, 'groupe' => 'Boutique', 'icone' => 'maillot'],
        'run' => function (Context $c): Response {
            $d = (new VoirPanierHandler($c->db))->handle($c->user()['id']);
            return Response::html(Layout::page($c, 'Mon panier', VoirPanierView::render($c, $d['lignes'], $d['total']), ['surtitre' => 'Boutique du club']));
        },
    ],
];
