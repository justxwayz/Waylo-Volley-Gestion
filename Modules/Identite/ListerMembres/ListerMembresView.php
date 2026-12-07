<?php
final class ListerMembresView
{
    public static function render(Context $c, array $d, string $q): string
    {
        $membres = $d['membres'];
        $qe = Html::e($q);
        $html = '<form method="get" class="carte" style="display:flex;gap:.6rem;flex-wrap:wrap;align-items:center"><input type="hidden" name="p" value="membres">'
              . '<input name="q" value="' . $qe . '" placeholder="Rechercher un nom ou un e-mail" aria-label="Rechercher" style="flex:1;min-width:200px">'
              . Ui::bouton('Rechercher', 'secondaire', null, 'filtre') . '</form>';
        if (!$membres) {
            return $html . Ui::carte(Ui::vide('Aucun membre trouvé.', 'equipe'));
        }
        $html .= '<div class="carte tableau"><table><thead><tr><th>Joueur</th><th>Rôle</th><th>État</th><th></th></tr></thead><tbody>';
        foreach ($membres as $m) {
            $actif = (int)$m['actif'] === 1;
            $action = $actif ? 'desactiver' : 'reactiver';
            $maillot = $m['role'] === 'membre' ? Ui::maillot($m['numero_maillot'] !== null ? (int)$m['numero_maillot'] : null, $m['poste']) . ' ' : '';
            $nom = $m['role'] === 'membre'
                ? '<a href="?p=joueur&id=' . (int)$m['id'] . '"><strong>' . Html::e($m['nom']) . '</strong></a>'
                : '<strong>' . Html::e($m['nom']) . '</strong>';
            $html .= '<tr><td><div style="display:flex;gap:.7rem;align-items:center">' . $maillot . '<div>' . $nom . '<br><span class="muted petit">' . Html::e($m['email']) . '</span></div></div></td>'
                   . '<td>' . Html::e(Roles::libelle($m['role'])) . '</td>'
                   . '<td>' . ($actif ? Ui::badge('Actif', 'present', 'coche') : Ui::badge('Désactivé', 'annulee')) . '</td><td style="text-align:right;white-space:nowrap">'
                   . '<form method="post" action="?p=membre/reinitialiser&id=' . (int)$m['id'] . '" class="inline" data-confirm="Réinitialiser le mot de passe de ' . Html::e($m['nom']) . ' ?">' . Html::csrfField($c->session)
                   . '<button class="btn btn-secondaire btn-petit" title="Réinitialiser le mot de passe">' . Icones::svg('cadenas', 15) . 'Mot de passe</button></form> '
                   . '<form method="post" action="?p=membre/' . $action . '&id=' . (int)$m['id'] . '" class="inline"' . ($actif ? ' data-confirm="Désactiver ' . Html::e($m['nom']) . ' ?"' : '') . '>' . Html::csrfField($c->session)
                   . '<button class="btn ' . ($actif ? 'btn-danger' : 'btn-secondaire') . ' btn-petit">' . ($actif ? 'Désactiver' : 'Réactiver') . '</button></form></td></tr>';
        }
        return $html . '</tbody></table></div>' . self::pagination($d, $q);
    }

    private static function pagination(array $d, string $q): string
    {
        $h = '<p class="muted petit" style="text-align:center">' . (int)$d['total'] . ' membre(s) · page ' . (int)$d['page'] . ' sur ' . (int)$d['pages'] . '</p>';
        if ($d['pages'] <= 1) {
            return $h;
        }
        $url = fn(int $p) => '?p=membres&page=' . $p . ($q !== '' ? '&q=' . rawurlencode($q) : '');
        $h .= '<nav class="pagination" aria-label="Pagination">';
        $h .= $d['page'] > 1 ? '<a href="' . Html::e($url($d['page'] - 1)) . '">&larr; Précédente</a>' : '';
        for ($i = 1; $i <= $d['pages']; $i++) {
            $h .= $i === (int)$d['page'] ? '<span aria-current="page">' . $i . '</span>' : '<a href="' . Html::e($url($i)) . '">' . $i . '</a>';
        }
        $h .= $d['page'] < $d['pages'] ? '<a href="' . Html::e($url($d['page'] + 1)) . '">Suivante &rarr;</a>' : '';
        return $h . '</nav>';
    }
}
