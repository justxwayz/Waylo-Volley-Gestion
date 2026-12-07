<?php
return [
    'seance/participants' => [
        'role' => 'coach',
        'run' => function (Context $c): Response {
            $d = (new VoirListeParticipantsHandler($c->db))->handle((int)($c->get['id'] ?? 0));
            if (!$d) {
                return Response::html(Layout::page($c, 'Séance introuvable', Ui::carte(Ui::vide('Cette séance n\'existe pas.', 'info', Ui::bouton('Retour au calendrier', 'secondaire', '?p=calendrier')))), 404);
            }
            return Response::html(Layout::page($c, 'Participants', VoirListeParticipantsView::render($d)));
        },
    ],
];
