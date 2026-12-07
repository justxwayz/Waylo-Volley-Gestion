<?php
return [
    'facture' => [
        'role' => 'membre',
        'run' => function (Context $c): Response {
            $u = $c->user();
            $d = (new GenererFactureHandler($c->db))->voir((int)($c->get['id'] ?? 0), $u['id'], Roles::atteint($u['role'], 'admin'), $c->now);
            if (!$d['ok']) {
                return Response::html(Layout::page($c, 'Facture', Ui::vide($d['erreur'], 'alerte', Ui::bouton('Mes commandes', 'primaire', '?p=commandes')), ['etroit' => true]), 404);
            }
            return Response::html(Layout::page($c, 'Facture', GenererFactureView::render($d), ['etroit' => true, 'surtitre' => 'Boutique du club']));
        },
    ],
];
