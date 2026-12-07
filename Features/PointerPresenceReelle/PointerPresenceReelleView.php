<?php
final class PointerPresenceReelleView
{
    private const ICONES = ['present' => 'coche', 'retard' => 'horloge', 'absent' => 'croix', 'excuse' => 'info'];

    public static function form(Context $c, array $f): string
    {
        $s = $f['seance'];
        $id = (int)$s['id'];
        $html = '<p><a href="?p=seance&id=' . $id . '">&larr; ' . Html::e($s['titre']) . ' · ' . Html::dateFr($s['debut']) . '</a></p>'
              . '<form method="post" action="?p=seance/pointage&id=' . $id . '">' . Html::csrfField($c->session)
              . '<section class="carte"><header class="carte-entete"><h2>Joueurs (' . count($f['joueurs']) . ')</h2>'
              . '<button type="button" class="btn btn-secondaire btn-petit" data-tous-presents>' . Icones::svg('coche', 15) . 'Tous présents</button></header>';
        foreach ($f['joueurs'] as $j) {
            $jid = (int)$j['id'];
            $html .= '<div class="pointage-ligne"><div style="display:flex;gap:.7rem;align-items:center">'
                   . Ui::maillot($j['numero_maillot'] !== null ? (int)$j['numero_maillot'] : null, $j['poste']) . '<strong>' . Html::e($j['nom']) . '</strong></div>'
                   . '<span class="petit muted" title="Réponse annoncée">' . ($j['reponse'] ? 'Avait répondu : ' . Html::e(mb_strtolower(Regles::libelleReponse($j['reponse']))) : 'Sans réponse') . '</span>'
                   . '<div class="statuts" role="radiogroup" aria-label="Présence de ' . Html::e($j['nom']) . '">';
            foreach (Regles::STATUTS_REELS as $valeur => $libelle) {
                $html .= '<label class="s-' . $valeur . '"><input type="radio" name="statut[' . $jid . ']" value="' . $valeur . '"' . ($j['suggestion'] === $valeur ? ' checked' : '') . '>'
                       . '<span>' . Icones::svg(self::ICONES[$valeur], 14) . Html::e($libelle) . '</span></label>';
            }
            $html .= '</div></div>';
        }
        return $html . '</section><div class="form-actions">' . Ui::bouton('Enregistrer le pointage', 'primaire', null, 'coche') . Ui::bouton('Retour', 'secondaire', '?p=seance&id=' . $id) . '</div></form>';
    }
}
