<?php
// Validation et lecture des champs d'une séance, communes à CreerSeance et ModifierSeance.
final class SeanceDonnees
{
    /**
     * @return array{ok:bool,erreur:?string,titre:string,debut:?string,fin:?string,lieu:string,type:string}
     *   debut / fin au format "Y-m-d H:i:s" quand ok
     */
    public static function valider(string $titre, string $debut, string $fin, string $lieu, string $type = 'technique'): array
    {
        $titre = trim($titre);
        $lieu = trim($lieu);
        $base = ['ok' => false, 'erreur' => null, 'titre' => $titre, 'debut' => null, 'fin' => null, 'lieu' => $lieu, 'type' => $type];
        if (!TypesSeance::estValide($type)) {
            return ['erreur' => 'Type de séance invalide.'] + $base;
        }

        if ($titre === '' || $lieu === '') {
            return ['erreur' => 'Le titre et le lieu sont obligatoires.'] + $base;
        }
        if (mb_strlen($titre) > 150 || mb_strlen($lieu) > 150) {
            return ['erreur' => 'Titre et lieu : 150 caractères maximum.'] + $base;
        }
        $d = self::parse($debut);
        $f = self::parse($fin);
        if (!$d || !$f) {
            return ['erreur' => 'Dates invalides.'] + $base;
        }
        if ($f <= $d) {
            return ['erreur' => 'La fin doit être après le début.'] + $base;
        }
        return ['ok' => true, 'debut' => $d->format('Y-m-d H:i:s'), 'fin' => $f->format('Y-m-d H:i:s')] + $base;
    }

    /** Accepte "2026-03-10T20:00" (input datetime-local) ou "2026-03-10 20:00:00". */
    public static function parse(string $v): ?DateTimeImmutable
    {
        $dt = DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $v) ?: DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $v);
        return $dt ?: null;
    }

    /** "2026-03-10 20:00:00" -> "2026-03-10T20:00" (valeur d'un input datetime-local) */
    public static function pourInput(?string $dt): string
    {
        return $dt ? str_replace(' ', 'T', substr($dt, 0, 16)) : '';
    }

    /** Staff pouvant encadrer une séance : coachs et admins actifs. @return array<int,array{id:int,nom:string,role:string}> */
    public static function entraineurs(PDO $db): array
    {
        return $db->query("SELECT id, nom, role FROM membre WHERE actif = 1 AND role IN ('coach','admin') ORDER BY role = 'coach' DESC, nom ASC")->fetchAll();
    }

    /** "" / null => null (non renseigné) ; id d'un coach ou admin actif => id ; sinon false (invalide). */
    public static function entraineur(PDO $db, mixed $valeur): int|null|false
    {
        if ($valeur === null || $valeur === '' || $valeur === '0' || $valeur === 0) {
            return null;
        }
        $s = $db->prepare("SELECT COUNT(*) FROM membre WHERE id = :i AND actif = 1 AND role IN ('coach','admin')");
        $s->execute([':i' => (int)$valeur]);
        return (int)$s->fetchColumn() > 0 ? (int)$valeur : false;
    }
}
