<?php
return [
    'profil' => [
        'role' => 'membre',
        'menu' => ['label' => 'Mon profil', 'ordre' => 90, 'groupe' => 'Mon espace', 'icone' => 'utilisateur'],
        'run' => function (Context $c): Response {
            $h = new ModifierMonProfilHandler($c->db);
            $id = $c->user()['id'];
            if (!$c->isPost()) {
                return Response::html(Layout::page($c, 'Mon profil', ModifierMonProfilView::form($c, $h->find($id)), ['etroit' => true, 'surtitre' => 'Mon espace']));
            }
            $r = $h->handle($id, $c->post['nom'] ?? '', $c->post['ancien'] ?? '', $c->post['nouveau'] ?? '',
                $c->user()['role'] === 'membre' ? ($c->post['poste'] ?? '') : false, $c->user()['role'] === 'membre' ? ($c->post['numero'] ?? '') : false);
            if (!$r['ok']) {
                return Response::html(Layout::page($c, 'Mon profil', ModifierMonProfilView::form($c, $h->find($id), $r['erreur']), ['etroit' => true, 'surtitre' => 'Mon espace']), 422);
            }
            $c->session->flash('Profil mis à jour.');
            return Response::redirect('?p=profil');
        },
    ],
];
