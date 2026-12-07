<?php
final class VoirEffectifView
{
    public static function render(array $d): string
    {
        $f = '<div class="filtres"><a href="?p=effectif"' . ($d['poste'] === '' ? ' aria-current="true"' : '') . '>Tous (' . (int)$d['total'] . ')</a>';
        foreach (Postes::LISTE as $cle => $p) {
            $f .= '<a href="?p=effectif&poste=' . Html::e($cle) . '"' . ($d['poste'] === $cle ? ' aria-current="true"' : '') . '>' . Html::e($p['libelle']) . ' (' . (int)($d['comptes'][$cle] ?? 0) . ')</a>';
        }
        $f .= '</div>';
        if (!$d['joueurs']) {
            return $f . Ui::carte(Ui::vide('Aucun joueur à ce poste.', 'equipe'));
        }
        $h = '<div class="joueurs">';
        foreach ($d['joueurs'] as $j) {
            $t = $j['stats']['taux'];
            $h .= '<a class="joueur" href="?p=joueur&id=' . (int)$j['id'] . '"><span class="numero" aria-hidden="true">' . ($j['numero_maillot'] ?? '') . '</span>'
                . Ui::maillot($j['numero_maillot'] !== null ? (int)$j['numero_maillot'] : null, $j['poste'])
                . '<strong>' . Html::e($j['nom']) . '</strong><span class="poste">' . Html::e(Postes::libelle($j['poste'])) . '</span>'
                . '<div class="barre" title="Taux de présence"><i style="width:' . (int)($t ?? 0) . '%"></i></div>'
                . '<span class="petit muted">' . ($t === null ? 'Pas encore de séance pointée' : $t . ' % de présence') . '</span></a>';
        }
        $h .= '</div>';
        $staff = '<ul class="liste">';
        foreach ($d['staff'] as $s) {
            $staff .= '<li><span class="avatar" style="background:var(--marine);color:#fff">' . Html::e(mb_strtoupper(mb_substr($s['nom'], 0, 1))) . '</span><div class="corps"><strong>' . Html::e($s['nom']) . '</strong><span>' . Html::e(Roles::libelle($s['role'])) . '</span></div></li>';
        }
        return $f . $h . '<div style="margin-top:1.2rem">' . Ui::carte($staff . '</ul>', 'Encadrement') . '</div>';
    }
}
