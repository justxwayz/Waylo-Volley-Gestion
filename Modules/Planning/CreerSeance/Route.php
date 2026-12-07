<?php
return [
    'seance/creer' => [
        'role' => 'admin',
        'menu' => ['label' => 'Nouvelle séance', 'ordre' => 30, 'groupe' => 'Gestion', 'icone' => 'plus'],
        'run' => function (Context $c): Response {
            if (!$c->isPost()) {
                return Response::html(Layout::page($c, 'Nouvelle séance', CreerSeanceView::form($c), ['etroit' => true, 'surtitre' => 'Planning']));
            }
            $p = $c->post;
            $r = (new CreerSeanceHandler($c->db))->handle($p['titre'] ?? '', $p['debut'] ?? '', $p['fin'] ?? '', $p['lieu'] ?? '', $c->now, $p['type'] ?? 'technique', $p['entraineur'] ?? null);
            if (!$r['ok']) {
                return Response::html(Layout::page($c, 'Nouvelle séance', CreerSeanceView::form($c, $r['erreur'], $p), ['etroit' => true, 'surtitre' => 'Planning']), 422);
            }
            $c->session->flash('Séance créée.');
            return Response::redirect('?p=seance&id=' . $r['id']);
        },
    ],
];
