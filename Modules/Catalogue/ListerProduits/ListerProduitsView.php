<?php
final class ListerProduitsView
{
    public static function render(Context $c, array $d): string
    {
        $filtres = '<nav class="filtres" aria-label="Catégories">' . self::lien('Tout', '', $d['categorie']);
        foreach (CatalogueApi::CATEGORIES as $k => $lib) {
            $filtres .= self::lien($lib, $k, $d['categorie']);
        }
        $filtres .= '</nav>';
        if (!$d['produits']) {
            return $filtres . Ui::vide('Aucun article dans cette catégorie pour le moment.', 'maillot');
        }
        $csrf = Html::csrfField($c->session);
        $cartes = '';
        foreach ($d['produits'] as $p) {
            $stock = (int)$p['stock'];
            $etat = $stock <= 0 ? Ui::badge('Rupture de stock', 'absent', 'croix') : ($stock <= 3 ? Ui::badge('Plus que ' . $stock, 'retard', 'horloge') : '');
            $achat = $stock > 0
                ? '<form method="post" action="?p=boutique/ajouter" class="achat">' . $csrf . '<input type="hidden" name="produit" value="' . (int)$p['id'] . '">'
                  . '<label class="sr-only" for="q' . (int)$p['id'] . '">Quantité</label><input id="q' . (int)$p['id'] . '" name="quantite" type="number" min="1" max="' . min(10, $stock) . '" value="1">'
                  . Ui::bouton('Ajouter', 'primaire', null, 'plus') . '</form>'
                : '';
            $cartes .= '<article class="produit"><div class="produit-visuel" aria-hidden="true">' . Icones::svg('maillot', 44) . '</div>'
                . '<div class="produit-corps"><p class="surtitre">' . Html::e(CatalogueApi::CATEGORIES[$p['categorie']]) . '</p><h3>' . Html::e($p['nom']) . '</h3>'
                . '<p class="produit-desc">' . Html::e($p['description']) . '</p>'
                . '<p class="produit-prix">' . Html::e(Prix::format((int)$p['prix_centimes'])) . ' ' . $etat . '</p>' . $achat . '</div></article>';
        }
        return $filtres . '<div class="produits">' . $cartes . '</div>';
    }

    private static function lien(string $lib, string $cat, string $courant): string
    {
        return '<a href="?p=boutique' . ($cat !== '' ? '&amp;categorie=' . $cat : '') . '"' . ($cat === $courant ? ' aria-current="true"' : '') . '>' . Html::e($lib) . '</a>';
    }
}
