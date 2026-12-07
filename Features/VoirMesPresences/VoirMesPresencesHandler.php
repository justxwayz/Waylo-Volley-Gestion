<?php
// SLICE VoirMesPresences : mon historique + mon taux de présence (calculé par Shared/Statistiques).
final class VoirMesPresencesHandler
{
    public function __construct(private PDO $db) {}

    /** @return array{lignes:array,stats:array{etait_la:int,absents:int,excuses:int,pointees:int,taux:?int}} */
    public function handle(int $membreId, DateTimeImmutable $now): array
    {
        $stmt = $this->db->prepare(
            'SELECT s.id, s.titre, s.debut, s.type, s.statut, p.reponse, p.presence_reelle
             FROM presence p JOIN seance s ON s.id = p.seance_id
             WHERE p.membre_id = :m
             ORDER BY s.debut DESC'
        );
        $stmt->execute([':m' => $membreId]);
        return ['lignes' => $stmt->fetchAll(), 'stats' => Statistiques::tauxMembre($this->db, $membreId, $now)];
    }
}
