<?php
final class GenererFactureView
{
    public static function render(array $d): string
    {
        $f = $d['facture'];
        $rows = '';
        foreach ($d['commande']['lignes'] as $l) {
            $rows .= '<tr><td>' . Html::e($l['nom']) . '</td><td class="num">' . Html::e(Prix::format($l['prix_centimes'])) . '</td><td class="num">' . (int)$l['quantite']
                . '</td><td class="num">' . Html::e(Prix::format($l['sous_total'])) . '</td></tr>';
        }
        return '<article class="facture"><header><h2>Facture ' . Html::e($f['numero']) . '</h2><p>Émise le ' . Html::e(Html::dateFr($f['emise_le'])) . '</p></header>'
            . '<p><strong>Waylo Volley</strong> · club de volley<br>Client : ' . Html::e($d['client']) . ' · commande n° ' . (int)$d['commande']['id'] . '</p>'
            . '<div class="tableau"><table><thead><tr><th>Article</th><th class="num">Prix unitaire</th><th class="num">Qté</th><th class="num">Total</th></tr></thead><tbody>' . $rows
            . '</tbody><tfoot><tr><th colspan="3">Total payé</th><th class="num">' . Html::e(Prix::format((int)$f['total_centimes'])) . '</th></tr></tfoot></table></div>'
            . '<p class="discret">Paiement simulé : document de démonstration sans valeur comptable.</p></article>'
            . '<div class="form-actions">' . Ui::bouton('Mes commandes', 'secondaire', '?p=commandes', 'fleche_g') . '</div>';
    }
}
