<?php
// Identité du club, utilisée sur les documents émis (factures). Valeurs fictives pour la démonstration,
// le lieu est modifiable par la variable d'environnement CLUB_LIEU.
final class Club
{
    public const NOM = 'Waylo Volley';
    public const STATUT = 'Association loi 1901 (club fictif de démonstration)';

    public static function lieu(): string
    {
        $v = getenv('CLUB_LIEU');
        return $v === false || $v === '' ? 'Lyon' : $v;
    }
}
