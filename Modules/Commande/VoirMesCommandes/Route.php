<?php
return [
    'commandes' => [
        'role' => 'membre',
        'menu' => ['label' => 'Mes commandes', 'ordre' => 22, 'groupe' => 'Boutique', 'icone' => 'calendrier'],
        'run' => fn(Context $c): Response => Response::html(Layout::page($c, 'Mes commandes', VoirMesCommandesView::render((new VoirMesCommandesHandler($c->db))->handle($c->user()['id'])), ['surtitre' => 'Boutique du club'])),
    ],
];
