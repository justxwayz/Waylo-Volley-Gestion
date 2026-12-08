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
        $date = Html::dateFr($f['emise_le']);
        $tampon = '<div class="tampon" aria-label="Tampon du club"><span class="tampon-nom">' . Html::e(mb_strtoupper(Club::NOM)) . '</span>'
            . '<span class="tampon-statut">PAYÉ</span><span class="tampon-date">' . Html::e($f['lieu']) . ', le ' . Html::e($date) . '</span></div>';
        return '<article class="facture"><header><h2>Facture ' . Html::e($f['numero']) . '</h2><p>Émise à ' . Html::e($f['lieu']) . ', le ' . Html::e($date) . '</p></header>'
            . '<div class="parties"><p><strong>Émetteur</strong><br>' . Html::e(Club::NOM) . '<br>' . Html::e(Club::STATUT) . '<br>' . Html::e(Club::lieu()) . '</p>'
            . '<p><strong>Débiteur</strong><br>' . Html::e($f['debiteur']) . '<br>Commande n° ' . (int)$d['commande']['id'] . '</p></div>'
            . '<div class="tableau"><table><thead><tr><th>Article</th><th class="num">Prix unitaire</th><th class="num">Qté</th><th class="num">Total</th></tr></thead><tbody>' . $rows
            . '</tbody><tfoot><tr><th colspan="3">Total payé</th><th class="num">' . Html::e(Prix::format((int)$f['total_centimes'])) . '</th></tr></tfoot></table></div>'
            . '<div class="reglement"><p><strong>Règlement :</strong> débité sur la banque «&nbsp;' . Html::e($f['banque']) . '&nbsp;», le ' . Html::e($date) . '.<br>'
            . 'TVA non applicable (association non assujettie, art. 293 B du CGI).</p>' . $tampon . '</div>'
            . '<p class="discret">Paiement simulé : document de démonstration sans valeur comptable.</p></article>'
            . '<div class="form-actions">' . Ui::bouton('Mes commandes', 'secondaire', '?p=commandes', 'fleche_g') . '</div>';
    }
}
