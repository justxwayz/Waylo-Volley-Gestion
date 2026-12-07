<?php
final class VoirTableauDeBordView
{
    private const JOURS = ['', 'lun.', 'mar.', 'mer.', 'jeu.', 'ven.', 'sam.', 'dim.'];
    private const MOIS = ['', 'janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];

    public static function opts(Context $c, array $d): array
    {
        $actions = Roles::atteint($c->user()['role'], 'admin') ? Ui::bouton('Nouvelle séance', 'primaire', '?p=seance/creer', 'plus') : '';
        return ['surtitre' => self::dateLongue($c->now), 'actions' => $actions];
    }

    public static function dateLongue(DateTimeImmutable $d): string
    {
        $jours = ['', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];
        $mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
        return $jours[(int)$d->format('N')] . ' ' . $d->format('j') . ' ' . $mois[(int)$d->format('n')] . ' ' . $d->format('Y');
    }

    public static function bloc(string $dt, bool $evt = false): string
    {
        $t = new DateTimeImmutable($dt);
        return '<span class="date-bloc' . ($evt ? ' evt' : '') . '"><i>' . self::MOIS[(int)$t->format('n')] . '</i><b>' . $t->format('j') . '</b></span>';
    }

    public static function render(Context $c, array $d): string
    {
        $taux = $d['taux'] === null ? '–' : $d['taux'] . ' %';
        $stats = '<div class="stats">'
            . Ui::stat((string)$d['joueurs'], 'Joueurs', 'licenciés actifs', 'equipe')
            . Ui::stat((string)$d['a_venir'], 'Séances à venir', 'au calendrier', 'calendrier')
            . Ui::stat($taux, 'Présence globale', $d['pointees'] . ' présences pointées', 'graphique')
            . Ui::stat($d['prochaine'] ? self::compteur($d['prochaine']['debut'], $c->now) : '–', 'Prochaine séance', $d['prochaine'] ? Html::e(self::JOURS[(int)(new DateTimeImmutable($d['prochaine']['debut']))->format('N')]) . ' ' . Html::heure($d['prochaine']['debut']) : 'aucune planifiée', 'horloge')
            . '</div>';

        $gauche = self::prochaine($c, $d['prochaine']) . self::dernieres($d['dernieres']);
        $droite = ($d['a_repondre'] ? self::aRepondre($d['a_repondre']) : '') . self::evenements($d['evenements'])
                . ($d['mon_taux'] ? self::monTaux($d['mon_taux']) : '');
        return $stats . '<div class="grille-dash"><div>' . $gauche . '</div><div>' . $droite . '</div></div>';
    }

    private static function compteur(string $debut, DateTimeImmutable $now): string
    {
        $j = (int)$now->setTime(0, 0)->diff((new DateTimeImmutable($debut))->setTime(0, 0))->format('%r%a');
        return $j <= 0 ? 'Auj.' : 'J-' . $j;
    }

    private static function prochaine(Context $c, ?array $s): string
    {
        if (!$s) {
            return Ui::carte(Ui::vide('Aucune séance planifiée.', 'calendrier'), 'Prochaine séance');
        }
        $quand = self::dateLongue(new DateTimeImmutable($s['debut'])) . ' · ' . Html::heure($s['debut']) . ' – ' . Html::heure($s['fin']);
        $reponse = $s['ma_reponse'] ? Ui::badgeStatut($s['ma_reponse']) : '';
        $actions = Ui::bouton('Voir la séance', 'primaire', '?p=seance&id=' . (int)$s['id'], 'ballon');
        $role = $c->user()['role'];
        return '<section class="terrain"><span class="compte">' . Html::e(self::compteur($s['debut'], $c->now) === 'Auj.' ? 'Aujourd\'hui' : 'Prochain rendez-vous') . '</span>'
             . '<h2>' . Html::e($s['titre']) . '</h2><div class="terrain-meta">'
             . '<span>' . Icones::svg('calendrier', 16) . Html::e($quand) . '</span>'
             . '<span>' . Icones::svg('lieu', 16) . Html::e($s['lieu']) . '</span>'
             . '<span>' . Icones::svg('equipe', 16) . (int)$s['nb_presents'] . ' joueur(s) annoncé(s)</span>'
             . ($s['entraineur_nom'] ? '<span>' . Icones::svg('utilisateur', 16) . Html::e($s['entraineur_nom']) . '</span>' : '') . '</div>'
             . '<div class="form-actions" style="margin:0">' . $actions . ($role === 'membre' ? ' ' . $reponse : '') . '</div></section>';
    }

    private static function dernieres(array $l): string
    {
        if (!$l) {
            return Ui::carte(Ui::vide('Aucune séance passée.'), 'Dernières séances');
        }
        $h = '<ul class="liste">';
        foreach ($l as $s) {
            $pointe = (int)$s['nb_pointes'] > 0;
            $total = (int)$s['nb_la'] + (int)$s['nb_absents'];
            $pct = $total > 0 ? (int)round(100 * $s['nb_la'] / $total) : 0;
            $h .= '<li>' . self::bloc($s['debut']) . '<div class="corps"><a href="?p=seance&id=' . (int)$s['id'] . '"><strong>' . Html::e($s['titre']) . '</strong></a>'
                . '<span>' . Html::heure($s['debut']) . ' · ' . Html::e(TypesSeance::libelle($s['type'])) . '</span></div>'
                . ($pointe ? '<div style="text-align:right;min-width:120px"><strong>' . (int)$s['nb_la'] . ' présents</strong><div class="barre" title="' . $pct . ' %"><i style="width:' . $pct . '%"></i></div></div>'
                           : '<span class="badge">À pointer</span>') . '</li>';
        }
        return Ui::carte($h . '</ul>', 'Dernières séances', '', '<a class="btn btn-discret btn-petit" href="?p=seances">Tout voir</a>');
    }

    private static function aRepondre(array $l): string
    {
        $h = '<ul class="liste">';
        foreach ($l as $s) {
            $h .= '<li>' . self::bloc($s['debut']) . '<div class="corps"><a href="?p=seance&id=' . (int)$s['id'] . '"><strong>' . Html::e($s['titre']) . '</strong></a><span>'
                . Html::heure($s['debut']) . ' · ' . Html::e($s['lieu']) . '</span></div><a class="btn btn-secondaire btn-petit" href="?p=seance&id=' . (int)$s['id'] . '">Répondre</a></li>';
        }
        return Ui::carte($h . '</ul>', 'Votre réponse est attendue');
    }

    private static function evenements(array $l): string
    {
        if (!$l) {
            return Ui::carte(Ui::vide('Aucun événement à venir.', 'trophee'), 'Événements à venir');
        }
        $h = '<ul class="liste">';
        foreach ($l as $e) {
            $h .= '<li>' . self::bloc($e['debut'], true) . '<div class="corps"><a href="?p=evenement&id=' . (int)$e['id'] . '"><strong>' . Html::e($e['titre']) . '</strong></a><span>'
                . Html::heure($e['debut']) . ' · ' . (int)$e['nb_inscrits'] . ' inscrit(s)' . ((int)$e['moi'] ? ' · vous êtes inscrit' : '') . '</span></div></li>';
        }
        return Ui::carte($h . '</ul>', 'Événements à venir', '', '<a class="btn btn-discret btn-petit" href="?p=evenements">Tout voir</a>');
    }

    private static function monTaux(array $t): string
    {
        $v = $t['taux'] === null ? '–' : $t['taux'] . ' %';
        $pct = $t['taux'] ?? 0;
        return Ui::carte('<p style="margin:0 0 .5rem"><span style="font:italic 800 2.4rem/1 var(--sport);color:var(--marine)">' . Html::e($v) . '</span> <span class="muted">de présence</span></p>'
            . '<div class="barre"><i style="width:' . $pct . '%"></i></div><p class="aide">' . (int)$t['etait_la'] . ' présence(s) sur ' . ((int)$t['etait_la'] + (int)$t['absents']) . ' séance(s) pointée(s)</p>'
            . '<a class="btn btn-discret btn-petit" href="?p=mes-presences">Voir le détail</a>', 'Ma présence');
    }
}
