<?php
// SLICE VoirCalendrier : séances ET événements de la grille du mois (jours des mois voisins compris),
// avec MA réponse / MON inscription. Lit les mêmes tables que le reste de l'application : une séance
// créée apparaît ici sans aucune étape supplémentaire.
final class VoirCalendrierHandler
{
    public function __construct(private PDO $db) {}

    /** Normalise le paramètre "YYYY-MM" (mois courant si invalide ou hors bornes 2000-2100). */
    public static function mois(?string $m, DateTimeImmutable $now): DateTimeImmutable
    {
        $d = $m ? DateTimeImmutable::createFromFormat('!Y-m', $m) : false;
        if ($d && ((int)$d->format('Y') < 2000 || (int)$d->format('Y') > 2100)) {
            $d = false;
        }
        return $d ?: $now->modify('first day of this month')->setTime(0, 0);
    }

    /** Première (lundi) et dernière case (dimanche) de la grille d'un mois. @return array{0:DateTimeImmutable,1:DateTimeImmutable} */
    public static function bornesGrille(DateTimeImmutable $mois): array
    {
        $premier = $mois->modify('first day of this month')->setTime(0, 0);
        $debut = $premier->modify('-' . ((int)$premier->format('N') - 1) . ' days');
        $dernier = $premier->modify('last day of this month');
        $fin = $dernier->modify('+' . (7 - (int)$dernier->format('N')) . ' days');
        return [$debut, $fin];
    }

    /** @return array{seances:array<int,array<string,mixed>>,evenements:array<int,array<string,mixed>>} */
    public function handle(int $membreId, DateTimeImmutable $mois): array
    {
        [$debut, $fin] = self::bornesGrille($mois);
        $d = $debut->format('Y-m-d 00:00:00');
        $f = $fin->modify('+1 day')->format('Y-m-d 00:00:00');
        return ['seances' => $this->seances($membreId, $d, $f), 'evenements' => $this->evenements($membreId, $d, $f)];
    }

    private function evenements(int $membreId, string $d, string $f): array
    {
        $stmt = $this->db->prepare(
            'SELECT e.id, e.titre, e.debut, e.fin, e.lieu, e.statut,
                    (SELECT COUNT(*) FROM inscription_evenement i WHERE i.evenement_id = e.id) AS nb_inscrits,
                    (SELECT COUNT(*) FROM inscription_evenement i WHERE i.evenement_id = e.id AND i.membre_id = :m) AS moi
             FROM evenement e WHERE e.debut >= :d AND e.debut < :f ORDER BY e.debut ASC'
        );
        $stmt->execute([':m' => $membreId, ':d' => $d, ':f' => $f]);
        return $stmt->fetchAll();
    }

    private function seances(int $membreId, string $d, string $f): array
    {
        $stmt = $this->db->prepare(
            'SELECT s.id, s.titre, s.debut, s.fin, s.lieu, s.statut, s.type, e.nom AS entraineur_nom,
                    p.reponse AS ma_reponse,
                    (SELECT COUNT(*) FROM presence x WHERE x.seance_id = s.id AND x.reponse = \'present\') AS nb_presents
             FROM seance s
             LEFT JOIN membre e ON e.id = s.entraineur_id
             LEFT JOIN presence p ON p.seance_id = s.id AND p.membre_id = :m
             WHERE s.debut >= :d AND s.debut < :f
             ORDER BY s.debut ASC'
        );
        $stmt->execute([':m' => $membreId, ':d' => $d, ':f' => $f]);
        return $stmt->fetchAll();
    }
}
