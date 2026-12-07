<?php
return [
    'seances' => [
        'role' => 'membre',
        'menu' => ['label' => 'Séances', 'ordre' => 12, 'groupe' => 'Club', 'icone' => 'ballon'],
        'run' => function (Context $c): Response {
            $d = (new ListerSeancesHandler($c->db))->handle((string)($c->get['quand'] ?? 'a_venir'), (string)($c->get['type'] ?? ''), (int)($c->get['page'] ?? 1), $c->now, $c->user()['id']);
            $actions = Roles::atteint($c->user()['role'], 'admin') ? Ui::bouton('Nouvelle séance', 'primaire', '?p=seance/creer', 'plus') : '';
            return Response::html(Layout::page($c, 'Séances', ListerSeancesView::render($d), ['surtitre' => 'Planning du club', 'actions' => $actions]));
        },
    ],
];
