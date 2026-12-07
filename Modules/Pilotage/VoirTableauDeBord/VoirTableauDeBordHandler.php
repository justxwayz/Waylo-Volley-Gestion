<?php
// SLICE VoirTableauDeBord : vue d'ensemble du club. Aucun calcul ici : tout vient de Shared/Statistiques,
// donc ces chiffres sont ceux du calendrier, des fiches et de "Mes présences".
final class VoirTableauDeBordHandler
{
    public function __construct(private PDO $db) {}

    public function handle(array $utilisateur, DateTimeImmutable $now): array
    {
        $id = (int)$utilisateur['id'];
        $club = Statistiques::tauxClub($this->db, $now);
        return [
            'joueurs'     => Statistiques::nombreJoueurs($this->db),
            'a_venir'     => Statistiques::seancesAVenir($this->db, $now),
            'taux'        => $club['taux'],
            'pointees'    => $club['pointees'],
            'prochaine'   => Statistiques::prochaineSeance($this->db, $now, $id),
            'dernieres'   => Statistiques::dernieresSeances($this->db, $now, 5),
            'evenements'  => Statistiques::evenementsAVenir($this->db, $now, 3, $id),
            'a_repondre'  => $utilisateur['role'] === 'membre' ? Statistiques::aRepondre($this->db, $now, $id, 3) : [],
            'mon_taux'    => $utilisateur['role'] === 'membre' ? Statistiques::tauxMembre($this->db, $id, $now) : null,
        ];
    }
}
