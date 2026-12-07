<?php
final class VoirPanierView
{
    public static function render(Context $c, array $lignes, int $total): string
    {
        if (!$lignes) {
            return Ui::vide('Votre panier est vide.', 'maillot', Ui::bouton('Voir la boutique', 'primaire', '?p=boutique', 'maillot'));
        }
        $csrf = Html::csrfField($c->session);
        $rows = '';
        $bloque = false;
        foreach ($lignes as $l) {
            $manque = $l['quantite'] > $l['stock'];
            $bloque = $bloque || $manque;
            $rows .= '<tr><td>' . Html::e($l['nom']) . ($manque ? ' ' . Ui::badge('Stock : ' . $l['stock'], 'absent', 'alerte') : '') . '</td>'
                . '<td class="num">' . Html::e(Prix::format($l['prix_centimes'])) . '</td><td class="num">' . (int)$l['quantite'] . '</td>'
                . '<td class="num">' . Html::e(Prix::format($l['sous_total'])) . '</td>'
                . '<td><form method="post" action="?p=panier/retirer">' . $csrf . '<input type="hidden" name="produit" value="' . (int)$l['produit_id'] . '">'
                . Ui::bouton('Retirer', 'discret', null, 'croix') . '</form></td></tr>';
        }
        $payer = $bloque
            ? '<p class="flash ko">' . Icones::svg('alerte', 18) . '<span>Retirez les articles en rupture avant de payer.</span></p>'
            : '<form method="post" action="?p=panier/payer">' . $csrf . Ui::bouton('Payer ' . Prix::format($total) . ' (paiement simulé)', 'primaire', null, 'coche') . '</form>';
        return '<div class="tableau"><table><thead><tr><th>Article</th><th class="num">Prix</th><th class="num">Qté</th><th class="num">Sous-total</th><th></th></tr></thead><tbody>'
            . $rows . '</tbody><tfoot><tr><th colspan="3">Total</th><th class="num">' . Html::e(Prix::format($total)) . '</th><th></th></tr></tfoot></table></div>'
            . '<div class="form-actions">' . $payer . '</div>';
    }
}
