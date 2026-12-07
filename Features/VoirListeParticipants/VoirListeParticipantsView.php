<?php
final class VoirListeParticipantsView
{
    public static function render(array $d): string
    {
        $s = $d['seance'];
        $groupes = ['present' => [], 'peut_etre' => [], 'absent' => []];
        foreach ($d['reponses'] as $r) {
            $groupes[$r['reponse']][] = $r;
        }
        $icones = ['present' => 'coche', 'peut_etre' => 'info', 'absent' => 'croix'];
        $html = '<p><a href="?p=seance&id=' . (int)$s['id'] . '">&larr; ' . Html::e($s['titre']) . ' · ' . Html::dateFr($s['debut']) . '</a></p><div class="grille-3">';
        foreach ($groupes as $cle => $liste) {
            $html .= Ui::carte(self::liste($liste), Regles::libelleReponse($cle) . ' (' . count($liste) . ')');
        }
        $html .= '</div>' . Ui::carte(self::liste($d['sans_reponse']) , 'Sans réponse (' . count($d['sans_reponse']) . ')');
        return $html;
    }

    private static function liste(array $l): string
    {
        if (!$l) {
            return '<p class="muted petit" style="margin:0">Personne</p>';
        }
        $h = '<ul class="liste">';
        foreach ($l as $m) {
            $h .= '<li>' . (array_key_exists('poste', $m) ? Ui::maillot($m['numero_maillot'] !== null ? (int)$m['numero_maillot'] : null, $m['poste']) : '') . '<div class="corps"><strong>' . Html::e($m['nom']) . '</strong></div></li>';
        }
        return $h . '</ul>';
    }
}
