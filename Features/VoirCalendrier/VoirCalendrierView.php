<?php
final class VoirCalendrierView
{
    private const MOIS = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    private const JOURS = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
    private const JOURS_LONGS = ['', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];
    private const MAX_PAR_CASE = 3;

    /** @param array{seances:array,evenements:array} $d */
    public static function render(array $d, DateTimeImmutable $mois, DateTimeImmutable $now): string
    {
        return self::barre($mois, $now) . self::grille($d, $mois, $now) . self::liste($d, $mois) . self::legende() . self::dialogue();
    }

    private static function barre(DateTimeImmutable $mois, DateTimeImmutable $now): string
    {
        $prev = $mois->modify('-1 month')->format('Y-m');
        $next = $mois->modify('+1 month')->format('Y-m');
        $aujourdhuiMois = $now->format('Y-m') === $mois->format('Y-m');
        $opt = '';
        foreach (range(1, 12) as $n) {
            $opt .= '<option value="' . $n . '"' . ($n === (int)$mois->format('n') ? ' selected' : '') . '>' . ucfirst(self::MOIS[$n]) . '</option>';
        }
        $ans = '';
        $an = (int)$mois->format('Y');
        foreach (range(min($an, (int)$now->format('Y') - 2), max($an, (int)$now->format('Y') + 2)) as $y) {
            $ans .= '<option' . ($y === $an ? ' selected' : '') . '>' . $y . '</option>';
        }
        return '<div class="cal-barre"><div class="cal-nav">'
            . '<a class="btn btn-secondaire" href="?p=calendrier&m=' . $prev . '" aria-label="Mois précédent" title="Mois précédent">' . Icones::svg('fleche_g', 18) . '</a>'
            . '<a class="btn btn-secondaire" href="?p=calendrier&m=' . $next . '" aria-label="Mois suivant" title="Mois suivant">' . Icones::svg('fleche_d', 18) . '</a>'
            . '<a class="btn ' . ($aujourdhuiMois ? 'btn-discret' : 'btn-secondaire') . '" href="?p=calendrier">Aujourd\'hui</a></div>'
            . '<div class="cal-titre" aria-live="polite">' . Html::e(self::MOIS[(int)$mois->format('n')] . ' ' . $mois->format('Y')) . '</div>'
            . '<form class="cal-selecteurs" method="get" action="" data-auto><input type="hidden" name="p" value="calendrier">'
            . '<select name="mois" aria-label="Mois">' . $opt . '</select><select name="annee" aria-label="Année">' . $ans . '</select>'
            . '<button class="btn btn-secondaire btn-petit" type="submit">Aller</button></form></div>';
    }

    /** Éléments (séances + événements) rangés par date "Y-m-d". */
    private static function parJour(array $d): array
    {
        $par = [];
        foreach ($d['seances'] as $s) {
            $par[substr($s['debut'], 0, 10)][] = ['t' => 's', 'x' => $s];
        }
        foreach ($d['evenements'] as $e) {
            $par[substr($e['debut'], 0, 10)][] = ['t' => 'e', 'x' => $e];
        }
        foreach ($par as &$l) {
            usort($l, fn($a, $b) => strcmp($a['x']['debut'], $b['x']['debut']));
        }
        return $par;
    }

    /** Grille complète : semaines entières, avec les jours du mois précédent / suivant en grisé. */
    private static function grille(array $d, DateTimeImmutable $mois, DateTimeImmutable $now): string
    {
        [$debut, $fin] = VoirCalendrierHandler::bornesGrille($mois);
        $par = self::parJour($d);
        $aujourdhui = $now->format('Y-m-d');
        $h = '<div class="cal-grille" role="grid" aria-label="Calendrier du mois">';
        foreach (self::JOURS as $j) {
            $h .= '<div class="cal-entete" role="columnheader">' . $j . '</div>';
        }
        for ($j = $debut; $j <= $fin; $j = $j->modify('+1 day')) {
            $date = $j->format('Y-m-d');
            $classe = 'cal-case' . ($j->format('Y-m') !== $mois->format('Y-m') ? ' hors' : '') . ($date === $aujourdhui ? ' aujourdhui' : '');
            $h .= '<div class="' . $classe . '" role="gridcell"><span class="cal-num"' . ($date === $aujourdhui ? ' aria-label="Aujourd\'hui"' : '') . '>' . $j->format('j') . '</span>';
            $items = $par[$date] ?? [];
            foreach (array_slice($items, 0, self::MAX_PAR_CASE) as $it) {
                $h .= self::item($it);
            }
            if (count($items) > self::MAX_PAR_CASE) {
                $h .= '<details class="cal-plus"><summary>+' . (count($items) - self::MAX_PAR_CASE) . ' autre(s)</summary>';
                foreach (array_slice($items, self::MAX_PAR_CASE) as $it) {
                    $h .= self::item($it);
                }
                $h .= '</details>';
            }
            $h .= '</div>';
        }
        return $h . '</div>';
    }

    private static function item(array $it): string
    {
        $x = $it['x'];
        $quand = self::JOURS_LONGS[(int)(new DateTimeImmutable($x['debut']))->format('N')] . ' ' . (new DateTimeImmutable($x['debut']))->format('j') . ' '
               . self::MOIS[(int)(new DateTimeImmutable($x['debut']))->format('n')] . ' · ' . Html::heure($x['debut']) . ' – ' . Html::heure($x['fin']);
        if ($it['t'] === 's') {
            $annulee = $x['statut'] === 'annulee';
            $fiche = ['titre' => $x['titre'] . ($annulee ? ' (annulée)' : ''), 'quand' => $quand, 'duree' => Ui::duree($x['debut'], $x['fin']), 'lieu' => $x['lieu'],
                'type' => TypesSeance::libelle($x['type'] ?? 'technique'), 'coach' => $x['entraineur_nom'] ?? '',
                'info' => (int)$x['nb_presents'] . ' joueur(s) annoncé(s)' . ($x['ma_reponse'] ? ' · ma réponse : ' . Regles::libelleReponse($x['ma_reponse']) : ''),
                'lien' => '?p=seance&id=' . (int)$x['id']];
            return '<a class="cal-item t-' . Html::e($x['type'] ?? 'technique') . ($annulee ? ' annulee' : '') . '" href="' . $fiche['lien'] . '" data-fiche="' . Html::e(json_encode($fiche, JSON_UNESCAPED_UNICODE)) . '" title="' . Html::e($x['titre']) . '">'
                 . '<span class="h">' . Html::heure($x['debut']) . '</span><span>' . Html::e($x['titre']) . '</span></a>';
        }
        $annule = $x['statut'] === 'annule';
        $fiche = ['titre' => $x['titre'] . ($annule ? ' (annulé)' : ''), 'quand' => $quand, 'duree' => Ui::duree($x['debut'], $x['fin']), 'lieu' => $x['lieu'], 'type' => 'Événement du club',
            'coach' => '', 'info' => (int)$x['nb_inscrits'] . ' inscrit(s)' . ((int)$x['moi'] ? ' · vous êtes inscrit' : ''), 'lien' => '?p=evenement&id=' . (int)$x['id']];
        return '<a class="cal-item evt' . ($annule ? ' annulee' : '') . '" href="' . $fiche['lien'] . '" data-fiche="' . Html::e(json_encode($fiche, JSON_UNESCAPED_UNICODE)) . '" title="' . Html::e($x['titre']) . '">'
             . '<span class="h">' . Html::heure($x['debut']) . '</span><span>' . Html::e($x['titre']) . '</span></a>';
    }

    private static function legende(): string
    {
        return '<div class="cal-legende"><span><i></i>Entraînement</span><span><i style="border-left-color:#44546f;background:#eef1f6"></i>Préparation physique</span>'
             . '<span><i style="border-left-color:var(--marine);background:var(--marine)"></i>Match</span>'
             . '<span><i style="border-left-color:var(--marine);background:#fff;outline:1px solid var(--marine);outline-offset:-1px"></i>Événement</span>'
             . '<span><i style="border-left-color:#9aa3b2;background:#f1f2f5"></i>Annulé</span></div>';
    }

    private static function dialogue(): string
    {
        return '<dialog id="fiche-dialog" aria-labelledby="fiche-titre"><div class="dlg-tete"><h2 id="fiche-titre" data-f="titre"></h2>'
             . '<button type="button" data-fermer aria-label="Fermer">' . Icones::svg('croix', 20) . '</button></div><div class="dlg-corps"><dl>'
             . '<dt>Quand</dt><dd data-f="quand"></dd><dt>Durée</dt><dd data-f="duree"></dd><dt>Lieu</dt><dd data-f="lieu"></dd>'
             . '<dt>Type</dt><dd data-f="type"></dd><dt>Entraîneur</dt><dd data-f="coach"></dd></dl>'
             . '<p class="muted" data-f="info"></p><a class="btn btn-primaire" data-f="lien" href="#">Ouvrir le détail</a></div></dialog>';
    }

    /** Liste chronologique du mois (petits écrans) : seules les entrées du mois affiché. */
    private static function liste(array $d, DateTimeImmutable $mois): string
    {
        $ym = $mois->format('Y-m');
        $items = [];
        foreach ($d['seances'] as $s) {
            $items[] = [$s['debut'], 's', $s];
        }
        foreach ($d['evenements'] as $e) {
            $items[] = [$e['debut'], 'e', $e];
        }
        $items = array_filter($items, fn($i) => substr($i[0], 0, 7) === $ym);
        usort($items, fn($a, $b) => strcmp($a[0], $b[0]));
        if (!$items) {
            return '<div class="cal-liste">' . Ui::vide('Aucune séance ni événement ce mois-ci.', 'calendrier') . '</div>';
        }
        $h = '<div class="cal-liste"><ul class="carte liste">';
        foreach ($items as [, $type, $x]) {
            $evt = $type === 'e';
            $annule = $x['statut'] === 'annulee' || $x['statut'] === 'annule';
            $h .= '<li>' . Ui::dateBloc($x['debut'], $evt) . '<div class="corps"><a href="?p=' . ($evt ? 'evenement' : 'seance') . '&id=' . (int)$x['id'] . '"><strong>' . Html::e($x['titre']) . '</strong></a>'
                . '<span>' . Html::heure($x['debut']) . ' – ' . Html::heure($x['fin']) . ' · ' . Html::e($x['lieu']) . '</span></div>'
                . ($annule ? Ui::badge('Annulé', 'annulee') : ($evt ? Ui::badge('Événement', 'evenement') : Ui::badgeType($x['type'] ?? 'technique'))) . '</li>';
        }
        return $h . '</ul></div>';
    }
}
