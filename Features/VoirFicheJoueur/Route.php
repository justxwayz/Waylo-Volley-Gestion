<?php
return [
    'joueur' => [
        'role' => 'membre',
        'run' => function (Context $c): Response {
            $d = (new VoirFicheJoueurHandler($c->db))->handle((int)($c->get['id'] ?? 0), $c->now);
            if (!$d) {
                return Response::html(Layout::page($c, 'Joueur introuvable', Ui::carte(Ui::vide('Ce joueur n\'existe pas.', 'equipe', Ui::bouton('Retour à l\'effectif', 'secondaire', '?p=effectif')))), 404);
            }
            return Response::html(Layout::page($c, $d['joueur']['nom'], VoirFicheJoueurView::render($c, $d), ['entete' => false]));
        },
    ],
];
