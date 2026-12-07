<?php
return [
    'boutique/ajouter' => [
        'role' => 'membre',
        'run' => function (Context $c): Response {
            if (!$c->isPost()) {
                return Response::redirect('?p=boutique');
            }
            $r = (new AjouterAuPanierHandler($c->db))->handle($c->user()['id'], (int)($c->post['produit'] ?? 0), (int)($c->post['quantite'] ?? 1));
            $c->session->flash($r['ok'] ? 'Article ajouté au panier.' : $r['erreur'], $r['ok'] ? 'ok' : 'ko');
            return Response::redirect($r['ok'] ? '?p=panier' : '?p=boutique');
        },
    ],
];
