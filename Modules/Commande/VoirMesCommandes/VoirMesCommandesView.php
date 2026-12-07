<?php
final class VoirMesCommandesView
{
    public static function render(array $commandes): string
    {
        if (!$commandes) {
            return Ui::vide('Aucune commande pour le moment.', 'maillot', Ui::bouton('Voir la boutique', 'primaire', '?p=boutique', 'maillot'));
        }
        $html = '';
        foreach ($commandes as $c) {
            $lignes = '';
            foreach ($c['lignes'] as $l) {
                $lignes .= '<li>' . (int)$l['quantite'] . ' × ' . Html::e($l['nom']) . ' <span class="discret">' . Html::e(Prix::format($l['sous_total'])) . '</span></li>';
            }
            $statut = $c['statut'] === 'payee' ? Ui::badge('Payée', 'present', 'coche') : Ui::badge('En attente', 'retard', 'horloge');
            $facture = $c['statut'] === 'payee' ? Ui::bouton('Facture', 'secondaire', '?p=facture&id=' . $c['id'], 'telecharger', '') : '';
            $html .= Ui::carte('<ul class="liste-simple">' . $lignes . '</ul><p><strong>Total : ' . Html::e(Prix::format($c['total_centimes'])) . '</strong></p>',
                'Commande n° ' . $c['id'] . ' · ' . Html::dateFr($c['passee_le']), '', $statut . $facture);
        }
        return $html;
    }
}
