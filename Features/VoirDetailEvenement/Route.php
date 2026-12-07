<?php
return [
    'evenement' => [
        'role' => 'membre',
        'run' => function (Context $c): Response {
            $d = (new VoirDetailEvenementHandler($c->db))->handle((int)($c->get['id'] ?? 0), $c->user()['id'], $c->now);
            if (!$d) {
                return Response::html(Layout::page($c, 'Événement introuvable', Ui::carte(Ui::vide('Cet événement n\'existe pas.', 'info', Ui::bouton('Retour au calendrier', 'secondaire', '?p=calendrier')))), 404);
            }
            return Response::html(Layout::page($c, 'Événement', VoirDetailEvenementView::render($c, $d), ['entete' => false]));
        },
    ],
];
