<?php
return [
    'effectif' => [
        'role' => 'membre',
        'menu' => ['label' => 'Effectif', 'ordre' => 18, 'groupe' => 'Club', 'icone' => 'equipe'],
        'run' => function (Context $c): Response {
            $d = (new VoirEffectifHandler($c->db))->handle($c->now, (string)($c->get['poste'] ?? ''));
            return Response::html(Layout::page($c, 'Effectif', VoirEffectifView::render($d), ['surtitre' => 'Saison 2026-2027']));
        },
    ],
];
