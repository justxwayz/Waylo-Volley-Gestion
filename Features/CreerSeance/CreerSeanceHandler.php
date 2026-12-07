<?php
// SLICE CreerSeance (admin) : validation (commune, voir Shared/SeanceDonnees) puis insertion.
final class CreerSeanceHandler
{
    public function __construct(private PDO $db) {}

    /** @return array{ok:bool,erreur:?string,id:?int} */
    public function handle(string $titre, string $debut, string $fin, string $lieu, DateTimeImmutable $now, string $type = 'technique', mixed $entraineur = null): array
    {
        $v = SeanceDonnees::valider($titre, $debut, $fin, $lieu, $type);
        if (!$v['ok']) {
            return ['ok' => false, 'erreur' => $v['erreur'], 'id' => null];
        }
        $coach = SeanceDonnees::entraineur($this->db, $entraineur);
        if ($coach === false) {
            return ['ok' => false, 'erreur' => 'Entraîneur invalide.', 'id' => null];
        }
        $this->db->prepare('INSERT INTO seance (titre, debut, fin, lieu, statut, type, entraineur_id, cree_le) VALUES (:t,:d,:f,:l,\'prevue\',:ty,:e,:c)')
            ->execute([':t' => $v['titre'], ':d' => $v['debut'], ':f' => $v['fin'], ':l' => $v['lieu'], ':ty' => $v['type'], ':e' => $coach, ':c' => $now->format('Y-m-d H:i:s')]);
        return ['ok' => true, 'erreur' => null, 'id' => (int)$this->db->lastInsertId()];
    }
}
