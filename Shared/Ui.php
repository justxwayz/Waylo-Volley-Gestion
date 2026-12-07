<?php
// Composants d'interface réutilisables (HTML pur, échappé). Aucune logique métier ici :
// les slices composent ces blocs, le style est dans public/style.css.
final class Ui
{
    /** Bouton ou lien-bouton. $style : primaire | secondaire | danger | discret */
    public static function bouton(string $libelle, string $style = 'primaire', ?string $href = null, ?string $icone = null, string $attrs = ''): string
    {
        $contenu = ($icone ? Icones::svg($icone, 16) : '') . '<span>' . Html::e($libelle) . '</span>';
        $classe = 'btn btn-' . Html::e($style);
        return $href !== null
            ? '<a class="' . $classe . '" href="' . Html::e($href) . '" ' . $attrs . '>' . $contenu . '</a>'
            : '<button class="' . $classe . '" ' . $attrs . '>' . $contenu . '</button>';
    }

    public static function carte(string $contenu, string $titre = '', string $classe = '', string $actions = ''): string
    {
        $entete = $titre !== '' || $actions !== ''
            ? '<header class="carte-entete"><h2>' . Html::e($titre) . '</h2>' . $actions . '</header>' : '';
        return '<section class="carte ' . Html::e($classe) . '">' . $entete . $contenu . '</section>';
    }

    /** Chiffre-clé façon tableau d'affichage. */
    public static function stat(string $valeur, string $libelle, string $detail = '', string $icone = ''): string
    {
        return '<div class="stat">' . ($icone ? '<span class="stat-ico">' . Icones::svg($icone, 20) . '</span>' : '')
             . '<div class="stat-num">' . Html::e($valeur) . '</div><div class="stat-lib">' . Html::e($libelle) . '</div>'
             . ($detail !== '' ? '<div class="stat-det">' . Html::e($detail) . '</div>' : '') . '</div>';
    }

    /** Pastille de statut : la forme (icône) et la teinte portent le sens, pas seulement la couleur. */
    public static function badge(string $texte, string $variante = 'neutre', ?string $icone = null): string
    {
        return '<span class="badge badge-' . Html::e($variante) . '">' . ($icone ? Icones::svg($icone, 13) : '') . Html::e($texte) . '</span>';
    }

    /** Badge d'un statut réel de présence (present|retard|absent|excuse) ou d'une réponse (present|absent|peut_etre). */
    public static function badgeStatut(?string $statut): string
    {
        return match ($statut) {
            'present'   => self::badge('Présent', 'present', 'coche'),
            'retard'    => self::badge('En retard', 'retard', 'horloge'),
            'absent'    => self::badge('Absent', 'absent', 'croix'),
            'excuse'    => self::badge('Excusé', 'excuse', 'info'),
            'peut_etre' => self::badge('Peut-être', 'excuse', 'info'),
            default     => self::badge('Sans réponse', 'neutre'),
        };
    }

    public static function badgeType(string $type): string
    {
        return self::badge(TypesSeance::libelle($type), 'type-' . $type);
    }

    public static function vide(string $message, string $icone = 'info', string $action = ''): string
    {
        return '<div class="vide">' . Icones::svg($icone, 28) . '<p>' . Html::e($message) . '</p>' . $action . '</div>';
    }

    public static function entete(string $titre, string $surtitre = '', string $actions = ''): string
    {
        return '<div class="page-entete"><div>' . ($surtitre !== '' ? '<p class="surtitre">' . Html::e($surtitre) . '</p>' : '')
             . '<h1>' . Html::e($titre) . '</h1></div>' . ($actions !== '' ? '<div class="page-actions">' . $actions . '</div>' : '') . '</div>';
    }

    /** Maillot de joueur : numéro + poste abrégé. */
    public static function maillot(?int $numero, ?string $poste): string
    {
        return '<span class="maillot" title="' . Html::e(Postes::libelle($poste)) . '"><b>' . ($numero ?? '–') . '</b><i>' . Html::e(Postes::court($poste)) . '</i></span>';
    }

    /** Durée "2 h", "1 h 30". */
    public static function duree(string $debut, string $fin): string
    {
        $min = max(0, (int)round(((new DateTimeImmutable($fin))->getTimestamp() - (new DateTimeImmutable($debut))->getTimestamp()) / 60));
        return intdiv($min, 60) . ' h' . ($min % 60 ? ' ' . str_pad((string)($min % 60), 2, '0', STR_PAD_LEFT) : '');
    }

    private const MOIS_COURTS = ['', 'janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];

    /** Petit bloc "calendrier" (mois abrégé + numéro du jour). */
    public static function dateBloc(string $dt, bool $evenement = false): string
    {
        $t = new DateTimeImmutable($dt);
        return '<span class="date-bloc' . ($evenement ? ' evt' : '') . '"><i>' . self::MOIS_COURTS[(int)$t->format('n')] . '</i><b>' . $t->format('j') . '</b></span>';
    }
}
