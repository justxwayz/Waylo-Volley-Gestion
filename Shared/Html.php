<?php
final class Html
{
    public static function e(mixed $v): string
    {
        return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
    }

    public static function dateFr(string $dt): string
    {
        return (new DateTimeImmutable($dt))->format('d/m/Y');
    }

    public static function heure(string $dt): string
    {
        return (new DateTimeImmutable($dt))->format('H:i');
    }

    public static function csrfField(Session $s): string
    {
        return '<input type="hidden" name="csrf" value="' . self::e($s->csrf()) . '">';
    }

    /** "lundi 7 décembre 2026" */
    public static function dateLongue(DateTimeImmutable $d): string
    {
        $jours = ['', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];
        $mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
        return $jours[(int)$d->format('N')] . ' ' . $d->format('j') . ' ' . $mois[(int)$d->format('n')] . ' ' . $d->format('Y');
    }
}
