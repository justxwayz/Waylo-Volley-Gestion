<?php
final class VoirMesPresencesView
{
    public static function render(array $d): string
    {
        $st = $d['stats'];
        $taux = $st['taux'] === null ? 'pas encore de séance pointée' : $st['taux'] . ' % (' . $st['etait_la'] . ' sur ' . ($st['etait_la'] + $st['absents']) . ', ' . $st['excuses'] . ' excusée(s))';
        $html = '<div class="card"><h2>Taux de présence</h2><p>' . Html::e($taux) . '</p></div>';
        if (!$d['lignes']) {
            return $html . '<p class="muted">Vous n\'avez encore répondu à aucune séance.</p>';
        }
        $html .= '<table><tr><th>Séance</th><th>Date</th><th>Ma réponse</th><th>Présence réelle</th></tr>';
        foreach ($d['lignes'] as $l) {
            $html .= '<tr><td><a href="?p=seance&id=' . (int)$l['id'] . '">' . Html::e($l['titre']) . '</a></td><td>'
                   . Html::dateFr($l['debut']) . '</td><td>' . Html::e(Regles::libelleReponse($l['reponse'])) . '</td><td>'
                   . Html::e($l['presence_reelle'] === null ? '-' : Regles::libelleStatutReel($l['presence_reelle'])) . '</td></tr>';
        }
        return $html . '</table>';
    }
}
