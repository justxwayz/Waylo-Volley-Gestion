<?php
final class ListerSeancesView
{
    public static function render(array $d): string
    {
        $lien = function (string $quand, string $type, string $texte, bool $actif) {
            $q = http_build_query(array_filter(['p' => 'seances', 'quand' => $quand, 'type' => $type], fn($v) => $v !== ''));
            return '<a href="?' . Html::e($q) . '"' . ($actif ? ' aria-current="true"' : '') . '>' . Html::e($texte) . '</a>';
        };
        $f = '<div class="filtres">';
        foreach (ListerSeancesHandler::PERIODES as $k => $l) {
            $f .= $lien($k, $d['type'], $l, $d['quand'] === $k);
        }
        $f .= '<span style="width:1px;background:var(--trait-fort);margin:0 .3rem"></span>' . $lien($d['quand'], '', 'Tous types', $d['type'] === '');
        foreach (TypesSeance::LISTE as $k => $l) {
            $f .= $lien($d['quand'], $k, $l, $d['type'] === $k);
        }
        $f .= '</div>';
        if (!$d['seances']) {
            return $f . Ui::carte(Ui::vide('Aucune séance ne correspond à ces filtres.', 'calendrier'));
        }
        $h = '<div class="tableau"><table><thead><tr><th>Séance</th><th>Horaire</th><th>Entraîneur</th><th>Participation</th></tr></thead><tbody>';
        foreach ($d['seances'] as $s) {
            $annulee = $s['statut'] === 'annulee';
            $part = $annulee ? Ui::badge('Annulée', 'annulee')
                  : ((int)$s['nb_pointes'] > 0 ? '<strong>' . (int)$s['nb_la'] . '</strong> <span class="muted petit">présents</span>'
                  : ((int)$s['nb_presents'] . ' <span class="muted petit">annoncé(s)</span>' . ($s['ma_reponse'] ? '<br>' . Ui::badgeStatut($s['ma_reponse']) : '')));
            $h .= '<tr><td><div style="display:flex;gap:.7rem;align-items:center">' . Ui::dateBloc($s['debut']) . '<div><a href="?p=seance&id=' . (int)$s['id'] . '"><strong>' . Html::e($s['titre']) . '</strong></a><br>' . Ui::badgeType($s['type']) . '</div></div></td>'
                . '<td>' . Html::heure($s['debut']) . ' – ' . Html::heure($s['fin']) . ' <span class="muted petit">(' . Ui::duree($s['debut'], $s['fin']) . ')</span><br><span class="muted petit">' . Html::e($s['lieu']) . '</span></td>'
                . '<td>' . Html::e($s['entraineur_nom'] ?: '–') . '</td><td>' . $part . '</td></tr>';
        }
        $h .= '</tbody></table></div>';
        $nav = '';
        if ($d['pages'] > 1) {
            $u = fn(int $p) => Html::e('?' . http_build_query(array_filter(['p' => 'seances', 'quand' => $d['quand'], 'type' => $d['type'], 'page' => $p], fn($v) => $v !== '')));
            $nav = '<nav class="pagination" aria-label="Pagination">' . ($d['page'] > 1 ? '<a href="' . $u($d['page'] - 1) . '">&larr; Précédente</a>' : '');
            for ($i = 1; $i <= $d['pages']; $i++) {
                $nav .= $i === $d['page'] ? '<span aria-current="page">' . $i . '</span>' : '<a href="' . $u($i) . '">' . $i . '</a>';
            }
            $nav .= ($d['page'] < $d['pages'] ? '<a href="' . $u($d['page'] + 1) . '">Suivante &rarr;</a>' : '') . '</nav>';
        }
        return $f . Ui::carte($h . $nav) . '<p class="muted petit" style="text-align:center">' . (int)$d['total'] . ' séance(s)</p>';
    }
}
