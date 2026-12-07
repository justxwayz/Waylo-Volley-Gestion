<?php
// SLICE ListerSeances : toutes les séances (à venir / passées / toutes) avec filtre par type et pagination.
// Lit la même table que le calendrier : une séance créée apparaît ici immédiatement.
final class ListerSeancesHandler
{
    public const PAR_PAGE = 15;
    public const PERIODES = ['a_venir' => 'À venir', 'passees' => 'Passées', 'toutes' => 'Toutes'];

    public function __construct(private PDO $db) {}

    /** @return array{seances:array,quand:string,type:string,page:int,pages:int,total:int} */
    public function handle(string $quand, string $type, int $page, DateTimeImmutable $now, int $membreId): array
    {
        $quand = isset(self::PERIODES[$quand]) ? $quand : 'a_venir';
        $type = TypesSeance::estValide($type) ? $type : '';
        $where = [];
        $params = [':m' => $membreId];
        if ($quand !== 'toutes') {
            $where[] = $quand === 'a_venir' ? 's.debut >= :now' : 's.debut < :now';
            $params[':now'] = $now->format('Y-m-d H:i:s');
        }
        if ($type !== '') {
            $where[] = 's.type = :type';
            $params[':type'] = $type;
        }
        $w = $where ? ' WHERE ' . implode(' AND ', $where) : '';
        $cnt = $this->db->prepare('SELECT COUNT(*) FROM seance s' . $w);
        $cnt->execute(array_diff_key($params, [':m' => 1]));
        $total = (int)$cnt->fetchColumn();
        $pages = max(1, (int)ceil($total / self::PAR_PAGE));
        $page = min(max(1, $page), $pages);
        $s = $this->db->prepare(
            'SELECT s.id, s.titre, s.debut, s.fin, s.lieu, s.statut, s.type, e.nom AS entraineur_nom, p.reponse AS ma_reponse, p.presence_reelle AS ma_presence,
                    (SELECT COUNT(*) FROM presence x WHERE x.seance_id = s.id AND x.reponse = \'present\') AS nb_presents,
                    (SELECT COUNT(*) FROM presence x WHERE x.seance_id = s.id AND x.presence_reelle IN (\'present\',\'retard\')) AS nb_la,
                    (SELECT COUNT(*) FROM presence x WHERE x.seance_id = s.id AND x.presence_reelle IS NOT NULL) AS nb_pointes
             FROM seance s LEFT JOIN membre e ON e.id = s.entraineur_id LEFT JOIN presence p ON p.seance_id = s.id AND p.membre_id = :m'
            . $w . ' ORDER BY s.debut ' . ($quand === 'passees' ? 'DESC' : 'ASC') . ' LIMIT ' . self::PAR_PAGE . ' OFFSET ' . (($page - 1) * self::PAR_PAGE)
        );
        $s->execute($params);
        return ['seances' => $s->fetchAll(), 'quand' => $quand, 'type' => $type, 'page' => $page, 'pages' => $pages, 'total' => $total];
    }
}
