<?php
return [
    'panier/retirer' => [
        'role' => 'membre',
        'run' => function (Context $c): Response {
            if ($c->isPost() && (new RetirerDuPanierHandler($c->db))->handle($c->user()['id'], (int)($c->post['produit'] ?? 0))) {
                $c->session->flash('Article retiré du panier.');
            }
            return Response::redirect('?p=panier');
        },
    ],
];
