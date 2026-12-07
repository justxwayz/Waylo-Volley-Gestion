<?php
// Montants en centimes (entiers) : jamais de flottants pour de l'argent.
final class Prix
{
    public static function format(int $centimes): string
    {
        return number_format($centimes / 100, 2, ',', "\u{202F}") . "\u{00A0}€";
    }

    /** "35", "35,5", "35.50" => 3500, 3550, 3550 ; null si invalide ou négatif. */
    public static function enCentimes(string $saisie): ?int
    {
        $s = str_replace([',', ' '], ['.', ''], trim($saisie));
        if (!preg_match('/^\d{1,6}(\.\d{1,2})?$/', $s)) {
            return null;
        }
        return (int)round((float)$s * 100);
    }
}
