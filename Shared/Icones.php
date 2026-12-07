<?php
// Jeu d'icônes SVG en ligne (tracés de type "outline", 24x24) : aucune dépendance, aucune police d'icônes.
final class Icones
{
    private const TRACES = [
        'accueil'   => '<path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/>',
        'calendrier'=> '<rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 2v4M16 2v4"/>',
        'ballon'    => '<circle cx="12" cy="12" r="9"/><path d="M12 3c-1.4 4.4.2 7.8 4.8 9.8"/><path d="M12 3c-1.4 4.4.2 7.8 4.8 9.8" transform="rotate(120 12 12)"/><path d="M12 3c-1.4 4.4.2 7.8 4.8 9.8" transform="rotate(240 12 12)"/>',
        'equipe'    => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6"/><path d="M16 4.5a3.5 3.5 0 010 7M18 14.3c2 .7 3.5 2.6 3.5 5.7"/>',
        'trophee'   => '<path d="M7 4h10v5a5 5 0 01-10 0V4z"/><path d="M7 6H4v2a3 3 0 003 3M17 6h3v2a3 3 0 01-3 3M12 14v4M8 21h8M9.5 18h5"/>',
        'coche'     => '<path d="M4 12.5l5 5L20 6.5"/>',
        'croix'     => '<path d="M6 6l12 12M18 6L6 18"/>',
        'horloge'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'lieu'      => '<path d="M12 21s7-6.2 7-11.5A7 7 0 005 9.5C5 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
        'plus'      => '<path d="M12 5v14M5 12h14"/>',
        'fleche_g'  => '<path d="M15 5l-7 7 7 7"/>',
        'fleche_d'  => '<path d="M9 5l7 7-7 7"/>',
        'telecharger'=> '<path d="M12 3v12M7 11l5 5 5-5M4 20h16"/>',
        'utilisateur'=> '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>',
        'sortie'    => '<path d="M9 4H5a1 1 0 00-1 1v14a1 1 0 001 1h4M15 8l4 4-4 4M19 12H9"/>',
        'menu'      => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'crayon'    => '<path d="M4 20l1-4L16.5 4.5a2 2 0 013 3L8 19l-4 1z"/>',
        'alerte'    => '<path d="M12 3l10 18H2L12 3z"/><path d="M12 10v5M12 18h.01"/>',
        'info'      => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7.5h.01"/>',
        'graphique' => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
        'repeter'   => '<path d="M17 2l4 4-4 4"/><path d="M3 11V9a3 3 0 013-3h15M7 22l-4-4 4-4"/><path d="M21 13v2a3 3 0 01-3 3H3"/>',
        'maillot'   => '<path d="M8 3L3 6l2 4 3-1v12h8V9l3 1 2-4-5-3a4 4 0 01-8 0z"/>',
        'cadenas'   => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 018 0v3"/>',
        'filtre'    => '<path d="M3 5h18l-7 8v6l-4-2v-4L3 5z"/>',
    ];

    public static function svg(string $nom, int $taille = 18): string
    {
        $trace = self::TRACES[$nom] ?? self::TRACES['info'];
        return '<svg class="ico" width="' . $taille . '" height="' . $taille . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
             . 'stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $trace . '</svg>';
    }

    public static function existe(string $nom): bool
    {
        return isset(self::TRACES[$nom]);
    }
}
