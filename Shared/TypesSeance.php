<?php
// Types de séances (référentiel unique).
final class TypesSeance
{
    public const LISTE = [
        'technique' => 'Technique',
        'physique'  => 'Préparation physique',
        'jeu'       => 'Jeu collectif',
        'match'     => 'Match',
    ];

    public static function valides(): array { return array_keys(self::LISTE); }
    public static function estValide(?string $t): bool { return $t !== null && isset(self::LISTE[$t]); }
    public static function libelle(?string $t): string { return self::LISTE[$t] ?? 'Séance'; }
}
