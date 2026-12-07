<?php
// SLICE PointerPresenceReelle (coach) : le jour J, on constate qui est venu.
// Statuts : présent, en retard, absent, excusé. Règles : séance commencée et non annulée ;
// tous les joueurs actifs sont pointés (celui qui n'est pas mentionné est "absent").
final class PointerPresenceReelleHandler
{
    public function __construct(private PDO $db) {}

    /** @return array{seance:array,joueurs:array}|null  joueurs : id, nom, poste, numero_maillot, reponse, presence_reelle, suggestion */
    public function formulaire(int $seanceId): ?array
    {
        $s = $this->db->prepare('SELECT * FROM seance WHERE id = :id');
        $s->execute([':id' => $seanceId]);
        $seance = $s->fetch();
        if (!$seance) {
            return null;
        }
        $m = $this->db->prepare(
            "SELECT m.id, m.nom, m.poste, m.numero_maillot, p.reponse, p.presence_reelle
             FROM membre m LEFT JOIN presence p ON p.membre_id = m.id AND p.seance_id = :s
             WHERE m.actif = 1 AND m.role = 'membre' ORDER BY " . Postes::ordreSql('m.poste') . ", m.nom ASC"
        );
        $m->execute([':s' => $seanceId]);
        $joueurs = $m->fetchAll();
        foreach ($joueurs as &$j) {
            $j['suggestion'] = $j['presence_reelle'] ?? self::suggerer($j['reponse']);
        }
        return ['seance' => $seance, 'joueurs' => $joueurs];
    }

    /** Pré-remplissage d'après la réponse annoncée : présent => présent, absent => excusé, sinon absent. */
    public static function suggerer(?string $reponse): string
    {
        return match ($reponse) { 'present' => 'present', 'absent' => 'excuse', default => 'absent' };
    }

    /**
     * @param array<int|string,string> $statuts membre_id => statut (present|retard|absent|excuse)
     * @return array{ok:bool,erreur:?string}
     */
    public function handle(int $seanceId, array $statuts, DateTimeImmutable $now): array
    {
        $f = $this->formulaire($seanceId);
        if (!$f) {
            return ['ok' => false, 'erreur' => 'Séance introuvable.'];
        }
        $seance = $f['seance'];
        if ($seance['statut'] === 'annulee') {
            return ['ok' => false, 'erreur' => 'Impossible de pointer une séance annulée.'];
        }
        if (new DateTimeImmutable($seance['debut']) > $now) {
            return ['ok' => false, 'erreur' => 'La séance n\'a pas encore commencé.'];
        }
        foreach ($statuts as $statut) {
            if (!Regles::statutReelValide((string)$statut)) {
                return ['ok' => false, 'erreur' => 'Statut de présence invalide.'];
            }
        }

        $this->db->beginTransaction();
        foreach ($f['joueurs'] as $j) {
            $statut = $statuts[$j['id']] ?? 'absent';
            $up = $this->db->prepare('UPDATE presence SET presence_reelle = :v WHERE membre_id = :m AND seance_id = :s');
            $up->execute([':v' => $statut, ':m' => $j['id'], ':s' => $seanceId]);
            if ($up->rowCount() === 0) {
                $this->db->prepare('INSERT INTO presence (membre_id, seance_id, reponse, reponse_le, presence_reelle) VALUES (:m,:s,NULL,NULL,:v)')
                    ->execute([':m' => $j['id'], ':s' => $seanceId, ':v' => $statut]);
            }
        }
        $this->db->commit();
        return ['ok' => true, 'erreur' => null];
    }
}
