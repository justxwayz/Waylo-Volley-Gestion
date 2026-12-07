<?php
// Règles métier réellement partagées par plusieurs slices (à garder minimal).
final class Regles
{
    /** Les réponses de présence se ferment X heures avant le début de la séance. */
    public const DELAI_REPONSE_HEURES = 2;

    public static function reponsesOuvertes(array $seance, DateTimeImmutable $now): bool
    {
        if ($seance['statut'] !== 'prevue') {
            return false;
        }
        $limite = (new DateTimeImmutable($seance['debut']))->modify('-' . self::DELAI_REPONSE_HEURES . ' hours');
        return $now < $limite;
    }

    /** Inscription possible : événement prévu, avant la date limite (et avant le début). */
    public static function inscriptionOuverte(array $evenement, DateTimeImmutable $now): bool
    {
        return $evenement['statut'] === 'prevu'
            && $now < new DateTimeImmutable($evenement['date_limite'])
            && $now < new DateTimeImmutable($evenement['debut']);
    }

    /** Présence réelle constatée par le coach. */
    public const STATUTS_REELS = ['present' => 'Présent', 'retard' => 'En retard', 'absent' => 'Absent', 'excuse' => 'Excusé'];

    public static function statutReelValide(?string $s): bool
    {
        return $s !== null && isset(self::STATUTS_REELS[$s]);
    }

    public static function libelleStatutReel(?string $s): string
    {
        return self::STATUTS_REELS[$s] ?? 'Non pointé';
    }

    /** Un joueur "en retard" était bien là : il compte comme présent. */
    public static function etaitLa(?string $statutReel): bool
    {
        return $statutReel === 'present' || $statutReel === 'retard';
    }

    /**
     * Taux de présence = (présents + retards) / (présents + retards + absents).
     * Les excusés (prévenus à l'avance) ne comptent ni pour ni contre. Null s'il n'y a rien à comptabiliser.
     */
    public static function taux(int $etaitLa, int $absents): ?int
    {
        $total = $etaitLa + $absents;
        return $total > 0 ? (int)round($etaitLa * 100 / $total) : null;
    }

    public static function libelleReponse(?string $r): string
    {
        return match ($r) {
            'present' => 'Présent',
            'absent' => 'Absent',
            'peut_etre' => 'Peut-être',
            default => 'Pas de réponse',
        };
    }
}
