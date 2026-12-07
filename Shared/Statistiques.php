<?php
// Toutes les statistiques du club sont calculées ICI, à partir des tables (jamais de chiffres en dur) :
// le tableau de bord, la fiche d'un joueur et "Mes présences" affichent donc forcément les mêmes valeurs,
// et une séance créée est prise en compte immédiatement.
//
// Séance comptabilisée = prévue (non annulée), déjà commencée, et pointée (au moins un statut réel enregistré).
// Taux de présence : voir Regles::taux().
final class Statistiques
{
    /** @return array{etait_la:int,absents:int,excuses:int,pointees:int,taux:?int} */
    public static function tauxMembre(PDO $db, int $membreId, DateTimeImmutable $now): array
    {
        return self::tauxSelon($db, 'AND p.membre_id = :m', [':m' => $membreId], $now);
    }

    /** @return array{etait_la:int,absents:int,excuses:int,pointees:int,taux:?int} */
    public static function tauxClub(PDO $db, DateTimeImmutable $now): array
    {
        return self::tauxSelon($db, 'AND m.role = \'membre\' AND m.actif = 1', [], $now);
    }

    /**
     * Taux de présence de chaque joueur actif en UNE requête. @return array<int,array{etait_la:int,absents:int,excuses:int,pointees:int,taux:?int}>
     */
    public static function tauxParJoueur(PDO $db, DateTimeImmutable $now): array
    {
        $s = $db->prepare(
            'SELECT p.membre_id, p.presence_reelle AS statut, COUNT(*) AS n
             FROM presence p JOIN seance s ON s.id = p.seance_id JOIN membre m ON m.id = p.membre_id
             WHERE s.statut = \'prevue\' AND s.debut < :now AND p.presence_reelle IS NOT NULL AND m.role = \'membre\' AND m.actif = 1
             GROUP BY p.membre_id, p.presence_reelle'
        );
        $s->execute([':now' => $now->format('Y-m-d H:i:s')]);
        $c = [];
        foreach ($s->fetchAll() as $r) {
            $c[(int)$r['membre_id']][$r['statut']] = (int)$r['n'];
        }
        $out = [];
        foreach ($c as $id => $x) {
            $la = ($x['present'] ?? 0) + ($x['retard'] ?? 0);
            $out[$id] = ['etait_la' => $la, 'absents' => $x['absent'] ?? 0, 'excuses' => $x['excuse'] ?? 0,
                'pointees' => $la + ($x['absent'] ?? 0) + ($x['excuse'] ?? 0), 'taux' => Regles::taux($la, $x['absent'] ?? 0)];
        }
        return $out;
    }

    private static function tauxSelon(PDO $db, string $filtre, array $params, DateTimeImmutable $now): array
    {
        $s = $db->prepare(
            'SELECT p.presence_reelle AS statut, COUNT(*) AS n
             FROM presence p JOIN seance s ON s.id = p.seance_id JOIN membre m ON m.id = p.membre_id
             WHERE s.statut = \'prevue\' AND s.debut < :now AND p.presence_reelle IS NOT NULL ' . $filtre . '
             GROUP BY p.presence_reelle'
        );
        $s->execute($params + [':now' => $now->format('Y-m-d H:i:s')]);
        $c = ['present' => 0, 'retard' => 0, 'absent' => 0, 'excuse' => 0];
        foreach ($s->fetchAll() as $r) {
            $c[$r['statut']] = (int)$r['n'];
        }
        $etaitLa = $c['present'] + $c['retard'];
        return [
            'etait_la' => $etaitLa, 'absents' => $c['absent'], 'excuses' => $c['excuse'],
            'pointees' => $etaitLa + $c['absent'] + $c['excuse'], 'taux' => Regles::taux($etaitLa, $c['absent']),
        ];
    }

    /** Joueurs = membres actifs avec le rôle "membre" (coachs et admins forment le staff). */
    public static function nombreJoueurs(PDO $db): int
    {
        return (int)$db->query("SELECT COUNT(*) FROM membre WHERE role = 'membre' AND actif = 1")->fetchColumn();
    }

    /** Séances prévues (non annulées) qui n'ont pas encore commencé. */
    public static function seancesAVenir(PDO $db, DateTimeImmutable $now): int
    {
        $s = $db->prepare("SELECT COUNT(*) FROM seance WHERE statut = 'prevue' AND debut >= :now");
        $s->execute([':now' => $now->format('Y-m-d H:i:s')]);
        return (int)$s->fetchColumn();
    }

    /** Prochaine séance prévue, avec l'entraîneur, ma réponse et le nombre de "présent" annoncés. */
    public static function prochaineSeance(PDO $db, DateTimeImmutable $now, int $membreId): ?array
    {
        $s = $db->prepare(
            "SELECT s.*, e.nom AS entraineur_nom, p.reponse AS ma_reponse,
                    (SELECT COUNT(*) FROM presence x WHERE x.seance_id = s.id AND x.reponse = 'present') AS nb_presents
             FROM seance s
             LEFT JOIN membre e ON e.id = s.entraineur_id
             LEFT JOIN presence p ON p.seance_id = s.id AND p.membre_id = :m
             WHERE s.statut = 'prevue' AND s.debut >= :now ORDER BY s.debut ASC LIMIT 1"
        );
        $s->execute([':m' => $membreId, ':now' => $now->format('Y-m-d H:i:s')]);
        return $s->fetch() ?: null;
    }

    /**
     * Dernières séances passées (non annulées) avec la participation constatée.
     * @return array<int,array<string,mixed>>
     */
    public static function dernieresSeances(PDO $db, DateTimeImmutable $now, int $limite = 5): array
    {
        $limite = max(1, $limite);
        $s = $db->prepare(
            "SELECT s.id, s.titre, s.debut, s.type, s.lieu,
                    SUM(CASE WHEN p.presence_reelle IN ('present','retard') THEN 1 ELSE 0 END) AS nb_la,
                    SUM(CASE WHEN p.presence_reelle = 'retard' THEN 1 ELSE 0 END) AS nb_retards,
                    SUM(CASE WHEN p.presence_reelle = 'absent' THEN 1 ELSE 0 END) AS nb_absents,
                    SUM(CASE WHEN p.presence_reelle = 'excuse' THEN 1 ELSE 0 END) AS nb_excuses,
                    COUNT(p.presence_reelle) AS nb_pointes
             FROM seance s LEFT JOIN presence p ON p.seance_id = s.id
             WHERE s.statut = 'prevue' AND s.debut < :now
             GROUP BY s.id, s.titre, s.debut, s.type, s.lieu
             ORDER BY s.debut DESC LIMIT " . $limite
        );
        $s->execute([':now' => $now->format('Y-m-d H:i:s')]);
        return $s->fetchAll();
    }

    /** @return array<int,array<string,mixed>> */
    public static function evenementsAVenir(PDO $db, DateTimeImmutable $now, int $limite = 3, int $membreId = 0): array
    {
        $limite = max(1, $limite);
        $s = $db->prepare(
            "SELECT e.id, e.titre, e.debut, e.lieu, e.date_limite,
                    (SELECT COUNT(*) FROM inscription_evenement i WHERE i.evenement_id = e.id) AS nb_inscrits,
                    (SELECT COUNT(*) FROM inscription_evenement i WHERE i.evenement_id = e.id AND i.membre_id = :m) AS moi
             FROM evenement e WHERE e.statut = 'prevu' AND e.debut >= :now ORDER BY e.debut ASC LIMIT " . $limite
        );
        $s->execute([':m' => $membreId, ':now' => $now->format('Y-m-d H:i:s')]);
        return $s->fetchAll();
    }

    /** Séances à venir dont les réponses sont encore ouvertes et auxquelles je n'ai pas répondu. */
    public static function aRepondre(PDO $db, DateTimeImmutable $now, int $membreId, int $limite = 3): array
    {
        $limite = max(1, $limite);
        $s = $db->prepare(
            "SELECT s.id, s.titre, s.debut, s.type, s.statut, s.lieu FROM seance s
             LEFT JOIN presence p ON p.seance_id = s.id AND p.membre_id = :m
             WHERE s.statut = 'prevue' AND s.debut >= :now AND (p.id IS NULL OR p.reponse IS NULL)
             ORDER BY s.debut ASC LIMIT " . ($limite * 3)
        );
        $s->execute([':m' => $membreId, ':now' => $now->format('Y-m-d H:i:s')]);
        $ouvertes = array_values(array_filter($s->fetchAll(), fn($x) => Regles::reponsesOuvertes($x, $now)));
        return array_slice($ouvertes, 0, $limite);
    }
}
