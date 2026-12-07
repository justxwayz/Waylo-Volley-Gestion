<?php
// SLICE ModifierSeance (admin) : on ne modifie pas une séance annulée ni déjà commencée (validation : Shared/SeanceDonnees).
final class ModifierSeanceHandler
{
    public function __construct(private PDO $db) {}

    public function find(int $id): ?array
    {
        $s = $this->db->prepare('SELECT * FROM seance WHERE id = :id');
        $s->execute([':id' => $id]);
        return $s->fetch() ?: null;
    }

    /** @return array{ok:bool,erreur:?string} */
    public function handle(int $id, string $titre, string $debut, string $fin, string $lieu, DateTimeImmutable $now, ?string $type = null, mixed $entraineur = false): array
    {
        $seance = $this->find($id);
        if (!$seance) {
            return ['ok' => false, 'erreur' => 'Séance introuvable.'];
        }
        if ($seance['statut'] === 'annulee') {
            return ['ok' => false, 'erreur' => 'Une séance annulée ne peut pas être modifiée.'];
        }
        if (new DateTimeImmutable($seance['debut']) <= $now) {
            return ['ok' => false, 'erreur' => 'Une séance déjà commencée ne peut plus être modifiée.'];
        }
        $v = SeanceDonnees::valider($titre, $debut, $fin, $lieu, $type ?? $seance['type']);
        if (!$v['ok']) {
            return ['ok' => false, 'erreur' => $v['erreur']];
        }
        // $entraineur === false : champ absent du formulaire, on conserve l'entraîneur actuel
        $coach = $entraineur === false ? $seance['entraineur_id'] : SeanceDonnees::entraineur($this->db, $entraineur);
        if ($coach === false) {
            return ['ok' => false, 'erreur' => 'Entraîneur invalide.'];
        }
        $this->db->prepare('UPDATE seance SET titre=:t, debut=:d, fin=:f, lieu=:l, type=:ty, entraineur_id=:e WHERE id=:id')
            ->execute([':t' => $v['titre'], ':d' => $v['debut'], ':f' => $v['fin'], ':l' => $v['lieu'], ':ty' => $v['type'], ':e' => $coach, ':id' => $id]);
        return ['ok' => true, 'erreur' => null];
    }
}
