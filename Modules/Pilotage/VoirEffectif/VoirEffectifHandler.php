<?php
// SLICE VoirEffectif : les joueurs du club (cartes de maillot), filtrables par poste, avec leur taux de présence.
final class VoirEffectifHandler
{
    public function __construct(private PDO $db) {}

    /** @return array{joueurs:array,poste:string,comptes:array<string,int>,staff:array} */
    public function handle(DateTimeImmutable $now, string $poste = ''): array
    {
        $poste = Postes::estValide($poste) ? $poste : '';
        $tous = $this->db->query(
            "SELECT id, nom, poste, numero_maillot FROM membre WHERE role = 'membre' AND actif = 1 ORDER BY " . Postes::ordreSql('poste') . ", numero_maillot ASC, nom ASC"
        )->fetchAll();
        $comptes = [];
        foreach ($tous as $j) {
            $comptes[(string)$j['poste']] = ($comptes[(string)$j['poste']] ?? 0) + 1;
        }
        $taux = Statistiques::tauxParJoueur($this->db, $now);
        $joueurs = [];
        foreach ($tous as $j) {
            if ($poste !== '' && $j['poste'] !== $poste) {
                continue;
            }
            $j['stats'] = $taux[(int)$j['id']] ?? ['etait_la' => 0, 'absents' => 0, 'excuses' => 0, 'pointees' => 0, 'taux' => null];
            $joueurs[] = $j;
        }
        $staff = $this->db->query("SELECT nom, role FROM membre WHERE role IN ('coach','admin') AND actif = 1 ORDER BY role = 'coach' DESC, nom ASC")->fetchAll();
        return ['joueurs' => $joueurs, 'poste' => $poste, 'comptes' => $comptes, 'staff' => $staff, 'total' => count($tous)];
    }
}
