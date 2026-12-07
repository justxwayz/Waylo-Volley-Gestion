<?php
return [
    'seance/modifier' => [
        'role' => 'admin',
        'run' => function (Context $c): Response {
            $h = new ModifierSeanceHandler($c->db);
            $id = (int)($c->get['id'] ?? 0);
            $s = $h->find($id);
            if (!$s) {
                return Response::html(Layout::page($c, 'Séance introuvable', Ui::carte(Ui::vide('Cette séance n\'existe pas.', 'info', Ui::bouton('Retour au calendrier', 'secondaire', '?p=calendrier')))), 404);
            }
            if (!$c->isPost()) {
                return Response::html(Layout::page($c, 'Modifier la séance', ModifierSeanceView::form($c, $s), ['etroit' => true]));
            }
            $p = $c->post;
            $r = $h->handle($id, $p['titre'] ?? '', $p['debut'] ?? '', $p['fin'] ?? '', $p['lieu'] ?? '', $c->now, $p['type'] ?? null, $p['entraineur'] ?? '');
            if (!$r['ok']) {
                return Response::html(Layout::page($c, 'Modifier la séance', ModifierSeanceView::form($c, $s, $r['erreur']), ['etroit' => true]), 422);
            }
            $c->session->flash('Séance modifiée.');
            return Response::redirect('?p=seance&id=' . $id);
        },
    ],
];
