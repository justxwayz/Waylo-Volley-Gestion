<?php
return [
    'calendrier' => [
        'role' => 'membre',
        'menu' => ['label' => 'Calendrier', 'ordre' => 10, 'groupe' => 'Club', 'icone' => 'calendrier'],
        'run' => function (Context $c): Response {
            $m = $c->get['m'] ?? null;
            if ($m === null && isset($c->get['mois'], $c->get['annee'])) {   // sélecteurs mois / année
                $m = sprintf('%04d-%02d', (int)$c->get['annee'], (int)$c->get['mois']);
            }
            $mois = VoirCalendrierHandler::mois($m, $c->now);
            $donnees = (new VoirCalendrierHandler($c->db))->handle($c->user()['id'], $mois);
            return Response::html(Layout::page($c, 'Calendrier', VoirCalendrierView::render($donnees, $mois, $c->now), ['surtitre' => 'Planning du club']));
        },
    ],
];
