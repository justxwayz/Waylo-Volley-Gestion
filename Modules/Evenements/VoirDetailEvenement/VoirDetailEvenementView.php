<?php
final class VoirDetailEvenementView
{
    public static function render(Context $c, array $d): string
    {
        $e = $d['evenement'];
        $id = (int)$e['id'];
        $role = $c->user()['role'];
        $annule = $e['statut'] === 'annule';
        $desc = $e['description'] !== null && $e['description'] !== '' ? '<p style="margin:.2rem 0 0">' . nl2br(Html::e($e['description'])) . '</p>' : '';
        $actions = Roles::atteint($role, 'coach') ? Ui::bouton('Exporter les inscrits', 'secondaire', '?p=export/inscrits&id=' . $id, 'telecharger') : '';
        if (Roles::atteint($role, 'admin') && !$annule) {
            $actions .= '<form method="post" action="?p=evenement/annuler&id=' . $id . '" class="inline" data-confirm="Annuler cet événement ?">' . Html::csrfField($c->session)
                      . '<button class="btn btn-danger">Annuler l\'événement</button></form>';
        }
        $html = Ui::entete($e['titre'], 'Événement du club', $actions);
        if ($annule) {
            $html .= '<p class="flash ko">' . Icones::svg('alerte', 18) . '<span>Cet événement est annulé.</span></p>';
        }
        $infos = '<dl class="fiche"><dt>Quand</dt><dd>' . Html::e(Html::dateLongue(new DateTimeImmutable($e['debut']))) . ', ' . Html::heure($e['debut']) . ' – ' . Html::heure($e['fin']) . '</dd>'
               . '<dt>Lieu</dt><dd>' . Html::e($e['lieu']) . '</dd>'
               . '<dt>Inscriptions</dt><dd>jusqu\'au ' . Html::dateFr($e['date_limite']) . ' à ' . Html::heure($e['date_limite']) . ' · ' . count($d['inscrits']) . ' inscrit(s)</dd></dl>' . $desc;
        $html .= '<div class="grille-dash"><div>' . Ui::carte($infos, 'Informations');

        if (Roles::atteint($role, 'coach')) {
            $noms = '';
            foreach ($d['inscrits'] as $i) {
                $noms .= '<li><span class="avatar" style="background:var(--bleu-pale);color:var(--marine);border-color:var(--bleu-pale-2)">' . Html::e(mb_strtoupper(mb_substr($i['nom'], 0, 1))) . '</span><div class="corps"><strong>' . Html::e($i['nom']) . '</strong></div></li>';
            }
            $html .= Ui::carte($noms ? '<ul class="liste">' . $noms . '</ul>' : Ui::vide('Personne n\'est encore inscrit.', 'equipe'), 'Inscrits (' . count($d['inscrits']) . ')');
        }
        $html .= '</div><div>';

        $corps = '<p style="margin:0 0 .8rem">' . ($d['inscrit'] ? Ui::badge('Vous êtes inscrit', 'present', 'coche') : Ui::badge('Non inscrit')) . '</p>';
        if ($d['ouvert']) {
            $corps .= '<form method="post" action="?p=evenement/inscrire&id=' . $id . '">' . Html::csrfField($c->session)
                    . ($d['inscrit']
                        ? '<button name="action" value="desinscrire" class="btn btn-secondaire">Me désinscrire</button>'
                        : '<button name="action" value="inscrire" class="btn btn-primaire">' . Icones::svg('coche', 16) . 'Je m\'inscris</button>')
                    . '</form>';
        } else {
            $corps .= '<p class="muted petit">Les inscriptions sont closes.</p>';
        }
        return $html . Ui::carte($corps, 'Mon inscription') . '</div></div>';
    }
}
