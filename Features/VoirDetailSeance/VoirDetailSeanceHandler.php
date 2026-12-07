<?php
// SLICE VoirDetailSeance : fiche d'une séance + ma réponse + compteurs.
final class VoirDetailSeanceHandler
{
    public function __construct(private PDO $db) {}

    /** @return array{seance:array,ma_reponse:?string,compteurs:array<string,int>,reel:array<string,int>,ouvert:bool}|null */
    public function handle(int $seanceId, int $membreId, DateTimeImmutable $now): ?array
    {
        $s = $this->db->prepare('SELECT s.*, e.nom AS entraineur_nom FROM seance s LEFT JOIN membre e ON e.id = s.entraineur_id WHERE s.id = :id');
        $s->execute([':id' => $seanceId]);
        $seance = $s->fetch();
        if (!$seance) {
            return null;
        }
        $m = $this->db->prepare('SELECT reponse FROM presence WHERE seance_id = :s AND membre_id = :m');
        $m->execute([':s' => $seanceId, ':m' => $membreId]);
        $ma = $m->fetchColumn();

        $c = $this->db->prepare('SELECT reponse, COUNT(*) AS n FROM presence WHERE seance_id = :s AND reponse IS NOT NULL GROUP BY reponse');
        $c->execute([':s' => $seanceId]);
        $compteurs = ['present' => 0, 'absent' => 0, 'peut_etre' => 0];
        foreach ($c->fetchAll() as $row) {
            $compteurs[$row['reponse']] = (int)$row['n'];
        }
        // Présence réellement constatée (après pointage)
        $r = $this->db->prepare('SELECT presence_reelle AS statut, COUNT(*) AS n FROM presence WHERE seance_id = :s AND presence_reelle IS NOT NULL GROUP BY presence_reelle');
        $r->execute([':s' => $seanceId]);
        $reel = ['present' => 0, 'retard' => 0, 'absent' => 0, 'excuse' => 0];
        foreach ($r->fetchAll() as $row) {
            $reel[$row['statut']] = (int)$row['n'];
        }
        return [
            'reel' => $reel,
            'seance' => $seance,
            'ma_reponse' => $ma === false ? null : $ma,
            'compteurs' => $compteurs,
            'ouvert' => Regles::reponsesOuvertes($seance, $now),
        ];
    }
}
