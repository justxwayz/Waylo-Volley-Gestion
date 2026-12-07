<?php
return [
    'tableau-de-bord' => [
        'role' => 'membre',
        'menu' => ['label' => 'Tableau de bord', 'ordre' => 5, 'groupe' => 'Club', 'icone' => 'accueil'],
        'run' => function (Context $c): Response {
            $d = (new VoirTableauDeBordHandler($c->db))->handle($c->user(), $c->now);
            return Response::html(Layout::page($c, 'Tableau de bord', VoirTableauDeBordView::render($c, $d), VoirTableauDeBordView::opts($c, $d)));
        },
    ],
];
