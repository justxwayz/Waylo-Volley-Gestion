<?php
return [
    'panier/payer' => [
        'role' => 'membre',
        'run' => function (Context $c): Response {
            if (!$c->isPost()) {
                return Response::redirect('?p=panier');
            }
            $r = (new PayerPanierHandler($c->db))->handle($c->user()['id'], $c->now);
            if (!$r['ok']) {
                $c->session->flash($r['erreur'], 'ko');
                return Response::redirect('?p=panier');
            }
            $c->session->flash('Paiement accepté (simulé). Merci !');
            return Response::redirect('?p=facture&id=' . $r['commande_id']);
        },
    ],
];
