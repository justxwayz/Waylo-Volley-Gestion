<?php
final class VoirFicheJoueurView
{
    public static function render(Context $c, array $d): string
    {
        $j = $d['joueur'];
        $st = $d['stats'];
        $actions = Ui::bouton('Effectif', 'secondaire', '?p=effectif', 'fleche_g');
        if ((int)$j['id'] === (int)$c->user()['id']) {
            $actions .= Ui::bouton('Modifier mon profil', 'primaire', '?p=profil', 'crayon');
        }
        $html = Ui::entete($j['nom'], Postes::libelle($j['poste']) . ((int)$j['actif'] ? '' : ' · compte désactivé'), $actions);
        $html .= '<div class="stats">'
            . Ui::stat($j['numero_maillot'] !== null ? '#' . $j['numero_maillot'] : '–', 'Maillot', Postes::libelle($j['poste']), 'maillot')
            . Ui::stat($st['taux'] === null ? '–' : $st['taux'] . ' %', 'Présence', $st['pointees'] . ' séance(s) pointée(s)', 'graphique')
            . Ui::stat((string)$st['etait_la'], 'Présences', 'retards compris', 'coche')
            . Ui::stat((string)($st['absents'] + $st['excuses']), 'Absences', $st['excuses'] . ' excusée(s)', 'croix') . '</div>';
        if (!$d['historique']) {
            return $html . Ui::carte(Ui::vide('Aucune séance pointée pour ce joueur.', 'calendrier'), 'Dernières séances');
        }
        $l = '<ul class="liste">';
        foreach ($d['historique'] as $h) {
            $l .= '<li>' . Ui::dateBloc($h['debut']) . '<div class="corps"><a href="?p=seance&id=' . (int)$h['id'] . '"><strong>' . Html::e($h['titre']) . '</strong></a><span>'
                . Html::heure($h['debut']) . ' · ' . Html::e(TypesSeance::libelle($h['type'])) . '</span></div>' . Ui::badgeStatut($h['presence_reelle']) . '</li>';
        }
        $infos = Roles::atteint($c->user()['role'], 'coach') ? '<p class="muted petit" style="margin-top:1rem">' . Html::e($j['email']) . '</p>' : '';
        return $html . Ui::carte($l . '</ul>' . $infos, 'Dernières séances');
    }
}
