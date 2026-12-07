<?php
return [
    'evenements' => [
        'role' => 'membre',
        'menu' => ['label' => 'Événements', 'ordre' => 15, 'groupe' => 'Club', 'icone' => 'trophee'],
        'run' => function (Context $c): Response {
            $passes = !empty($c->get['passes']);
            $liste = (new ListerEvenementsHandler($c->db))->handle($c->user()['id'], $c->now, $passes);
            return Response::html(Layout::page($c, $passes ? 'Événements passés' : 'Événements à venir', ListerEvenementsView::render($liste, $passes), ['surtitre' => 'Vie du club', 'actions' => Roles::atteint($c->user()['role'], 'admin') ? Ui::bouton('Nouvel événement', 'primaire', '?p=evenement/creer', 'plus') : '']));
        },
    ],
];
