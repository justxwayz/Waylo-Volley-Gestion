<?php
final class PointerPresenceReelleView
{
    public static function form(Context $c, array $f): string
    {
        $s = $f['seance'];
        $id = (int)$s['id'];
        $html = '<p><a href="?p=seance&id=' . $id . '">&larr; ' . Html::e($s['titre']) . ' (' . Html::dateFr($s['debut']) . ')</a></p>'
              . '<form method="post" action="?p=seance/pointage&id=' . $id . '" class="card">' . Html::csrfField($c->session)
              . '<table><tr><th>Joueur</th><th>A répondu</th><th>Présence réelle</th></tr>';
        foreach ($f['joueurs'] as $j) {
            $html .= '<tr><td>' . Html::e($j['nom']) . '</td><td>' . Html::e(Regles::libelleReponse($j['reponse'])) . '</td><td>';
            foreach (Regles::STATUTS_REELS as $valeur => $libelle) {
                $html .= '<label><input type="radio" name="statut[' . (int)$j['id'] . ']" value="' . $valeur . '"'
                       . ($j['suggestion'] === $valeur ? ' checked' : '') . '> ' . Html::e($libelle) . '</label> ';
            }
            $html .= '</td></tr>';
        }
        return $html . '</table><p><button>Enregistrer le pointage</button></p></form>';
    }
}
