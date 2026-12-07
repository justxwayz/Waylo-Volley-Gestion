<?php
final class VoirDetailSeanceView
{
    public static function render(Context $c, array $d): string
    {
        $s = $d['seance'];
        $id = (int)$s['id'];
        $role = $c->user()['role'];
        $annulee = $s['statut'] === 'annulee';
        $passee = new DateTimeImmutable($s['debut']) <= $c->now;
        $csrf = Html::csrfField($c->session);

        $actions = '';
        if (Roles::atteint($role, 'coach')) {
            $actions .= Ui::bouton('Participants', 'secondaire', '?p=seance/participants&id=' . $id, 'equipe');
            if (!$annulee && $passee) {
                $actions .= Ui::bouton('Pointage', 'primaire', '?p=seance/pointage&id=' . $id, 'coche');
            }
            $actions .= Ui::bouton('Export CSV', 'discret', '?p=export/presences&seance=' . $id, 'telecharger');
        }
        if (Roles::atteint($role, 'admin') && !$annulee && !$passee) {
            $actions .= Ui::bouton('Modifier', 'secondaire', '?p=seance/modifier&id=' . $id, 'crayon');
        }
        if (Roles::atteint($role, 'admin') && $s['statut'] === 'prevue' && !$passee) {
            $actions .= '<form method="post" action="?p=seance/annuler&id=' . $id . '" class="inline" data-confirm="Annuler cette séance ? Les joueurs ne pourront plus répondre.">' . $csrf
                      . '<button class="btn btn-danger">Annuler la séance</button></form>';
        }
        $html = Ui::entete($s['titre'], 'Séance · ' . TypesSeance::libelle($s['type'] ?? 'technique'), $actions);
        if ($annulee) {
            $html .= '<p class="flash ko">' . Icones::svg('alerte', 18) . '<span>Cette séance est annulée.</span></p>';
        }

        $infos = '<dl class="fiche"><dt>Date</dt><dd>' . Html::e(Html::dateLongue(new DateTimeImmutable($s['debut']))) . '</dd>'
               . '<dt>Horaire</dt><dd>' . Html::heure($s['debut']) . ' – ' . Html::heure($s['fin']) . ' (' . Ui::duree($s['debut'], $s['fin']) . ')</dd>'
               . '<dt>Lieu</dt><dd>' . Html::e($s['lieu']) . '</dd>'
               . '<dt>Type</dt><dd>' . Ui::badgeType($s['type'] ?? 'technique') . '</dd>'
               . '<dt>Entraîneur</dt><dd>' . Html::e($s['entraineur_nom'] ?: 'Non renseigné') . '</dd></dl>';
        $cp = $d['compteurs'];
        $annonces = '<p class="muted" style="margin:1rem 0 0">Réponses : <strong>' . $cp['present'] . '</strong> présent(s) · ' . $cp['peut_etre'] . ' peut-être · ' . $cp['absent'] . ' absent(s)</p>';
        $gauche = Ui::carte($infos . $annonces, 'Informations');

        $r = $d['reel'];
        if (array_sum($r) > 0) {
            $la = $r['present'] + $r['retard'];
            $taux = Regles::taux($la, $r['absent']);
            $gauche .= Ui::carte('<div class="grille-2" style="gap:.6rem">'
                . '<div><span class="muted petit">Présents</span><br><strong style="font:italic 800 1.8rem var(--sport)">' . $la . '</strong> <span class="muted petit">dont ' . $r['retard'] . ' en retard</span></div>'
                . '<div><span class="muted petit">Absents</span><br><strong style="font:italic 800 1.8rem var(--sport)">' . $r['absent'] . '</strong> <span class="muted petit">+ ' . $r['excuse'] . ' excusé(s)</span></div></div>'
                . '<div class="barre" style="margin-top:.8rem"><i style="width:' . (int)$taux . '%"></i></div><p class="aide">Taux de présence : ' . ($taux === null ? '–' : $taux . ' %') . '</p>', 'Présence constatée');
        } elseif ($passee && !$annulee && Roles::atteint($role, 'coach')) {
            $gauche .= Ui::carte(Ui::vide('Le pointage de cette séance n\'a pas encore été fait.', 'coche', Ui::bouton('Faire le pointage', 'primaire', '?p=seance/pointage&id=' . $id)), 'Présence constatée');
        }

        $rep = '<p style="margin:0 0 .8rem">' . Ui::badgeStatut($d['ma_reponse']) . '</p>';
        if ($d['ouvert']) {
            $rep .= '<form method="post" action="?p=presence/repondre&id=' . $id . '" class="form-actions" style="margin:0">' . $csrf
                  . '<button name="reponse" value="present" class="btn btn-primaire">' . Icones::svg('coche', 16) . 'Je viens</button>'
                  . '<button name="reponse" value="peut_etre" class="btn btn-secondaire">Peut-être</button>'
                  . '<button name="reponse" value="absent" class="btn btn-danger">Je ne viens pas</button></form>';
        } else {
            $rep .= '<p class="muted petit" style="margin:0">Les réponses sont closes pour cette séance.</p>';
        }
        return $html . '<div class="grille-dash"><div>' . $gauche . '</div><div>' . Ui::carte($rep, 'Ma réponse') . '</div></div>';
    }
}
