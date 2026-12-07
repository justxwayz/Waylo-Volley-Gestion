<?php
// SLICE VoirFicheJoueur : fiche d'un joueur (poste, numéro, taux de présence et dernières séances).
final class VoirFicheJoueurHandler
{
    public function __construct(private PDO $db) {}

    /** @return array{joueur:array,stats:array,historique:array}|null */
    public function handle(int $id, DateTimeImmutable $now): ?array
    {
        $m = $this->db->prepare("SELECT id, nom, email, role, poste, numero_maillot, actif, cree_le FROM membre WHERE id = :id AND role = 'membre'");
        $m->execute([':id' => $id]);
        $joueur = $m->fetch();
        if (!$joueur) {
            return null;
        }
        $h = $this->db->prepare(
            "SELECT s.id, s.titre, s.debut, s.type, p.reponse, p.presence_reelle
             FROM presence p JOIN seance s ON s.id = p.seance_id
             WHERE p.membre_id = :m AND s.statut = 'prevue' AND s.debut < :now AND p.presence_reelle IS NOT NULL
             ORDER BY s.debut DESC LIMIT 8"
        );
        $h->execute([':m' => $id, ':now' => $now->format('Y-m-d H:i:s')]);
        return ['joueur' => $joueur, 'stats' => Statistiques::tauxMembre($this->db, $id, $now), 'historique' => $h->fetchAll()];
    }
}
