<?php
final class CreerProduitView
{
    public static function form(Context $c, ?string $erreur = null, array $v = []): string
    {
        $err = $erreur ? '<p class="flash ko" role="alert">' . Icones::svg('alerte', 18) . '<span>' . Html::e($erreur) . '</span></p>' : '';
        $csrf = Html::csrfField($c->session);
        $options = '';
        foreach (CatalogueApi::CATEGORIES as $k => $lib) {
            $options .= '<option value="' . $k . '"' . (($v['categorie'] ?? '') === $k ? ' selected' : '') . '>' . Html::e($lib) . '</option>';
        }
        $btn = Ui::bouton('Ajouter à la boutique', 'primaire', null, 'plus');
        return $err . '<form method="post" action="?p=boutique/produit/creer" class="carte">' . $csrf
            . '<label for="nom">Nom</label><input id="nom" name="nom" value="' . Html::e($v['nom'] ?? '') . '" required maxlength="120">'
            . '<label for="description">Description</label><textarea id="description" name="description" rows="3" maxlength="500">' . Html::e($v['description'] ?? '') . '</textarea>'
            . '<div class="form-ligne"><div><label for="categorie">Catégorie</label><select id="categorie" name="categorie">' . $options . '</select></div>'
            . '<div><label for="prix">Prix (€)</label><input id="prix" name="prix" inputmode="decimal" value="' . Html::e($v['prix'] ?? '') . '" required></div>'
            . '<div><label for="stock">Stock</label><input id="stock" name="stock" inputmode="numeric" value="' . Html::e($v['stock'] ?? '0') . '" required></div></div>'
            . '<div class="form-actions">' . $btn . '</div></form>';
    }
}
