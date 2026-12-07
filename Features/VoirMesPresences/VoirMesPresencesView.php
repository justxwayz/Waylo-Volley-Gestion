<?php
final class VoirMesPresencesView
{
    public static function render(array $d): string
    {
        $st = $d['stats'];
        $taux = $st['taux'];
        $stats = '<div class="stats">'
            . Ui::stat($taux === null ? '–' : $taux . ' %', 'Taux de présence', 'excusés non comptés', 'graphique')
            . Ui::stat((string)$st['etait_la'], 'Présences', 'dont retards inclus', 'coche')
            . Ui::stat((string)$st['absents'], 'Absences', 'non excusées', 'croix')
            . Ui::stat((string)$st['excuses'], 'Excusées', 'prévenu à l\'avance', 'info') . '</div>';
        if (!$d['lignes']) {
            return $stats . Ui::carte(Ui::vide('Vous n\'avez encore répondu à aucune séance.', 'calendrier', Ui::bouton('Voir le calendrier', 'primaire', '?p=calendrier')));
        }
        $h = '<div class="tableau"><table><thead><tr><th>Séance</th><th>Date</th><th>Ma réponse</th><th>Présence réelle</th></tr></thead><tbody>';
        foreach ($d['lignes'] as $l) {
            $annulee = $l['statut'] === 'annulee';
            $h .= '<tr><td><a href="?p=seance&id=' . (int)$l['id'] . '"><strong>' . Html::e($l['titre']) . '</strong></a><br>' . Ui::badgeType($l['type'] ?? 'technique') . '</td>'
                . '<td>' . Html::dateFr($l['debut']) . '<br><span class="muted petit">' . Html::heure($l['debut']) . '</span></td>'
                . '<td>' . ($l['reponse'] ? Ui::badgeStatut($l['reponse']) : '<span class="muted petit">–</span>') . '</td>'
                . '<td>' . ($annulee ? Ui::badge('Séance annulée', 'annulee') : ($l['presence_reelle'] ? Ui::badgeStatut($l['presence_reelle']) : '<span class="muted petit">À venir ou non pointé</span>')) . '</td></tr>';
        }
        return $stats . Ui::carte($h . '</tbody></table></div>', 'Mon historique');
    }
}
