<?php
// Les 5 postes du volley-ball (référentiel unique : libellés, abréviations, ordre d'affichage).
final class Postes
{
    public const LISTE = [
        'passeur'           => ['libelle' => 'Passeur',                 'court' => 'PAS'],
        'reception_attaque' => ['libelle' => 'Réceptionneur-attaquant', 'court' => 'R4'],
        'central'           => ['libelle' => 'Central',                 'court' => 'CEN'],
        'pointu'            => ['libelle' => 'Pointu',                  'court' => 'POI'],
        'libero'            => ['libelle' => 'Libéro',                  'court' => 'LIB'],
    ];

    public static function valides(): array { return array_keys(self::LISTE); }
    public static function estValide(?string $p): bool { return $p !== null && isset(self::LISTE[$p]); }
    public static function libelle(?string $p): string { return self::LISTE[$p]['libelle'] ?? 'Poste non renseigné'; }
    public static function court(?string $p): string { return self::LISTE[$p]['court'] ?? '-'; }

    /** Ordre de tri SQL : passeurs, R4, centraux, pointus, libéros. */
    public static function ordreSql(string $colonne = 'poste'): string
    {
        $cases = '';
        foreach (array_keys(self::LISTE) as $i => $p) {
            $cases .= " WHEN '$p' THEN $i";
        }
        return "CASE $colonne$cases ELSE 99 END";
    }
}
