<?php
// SLICE GenererFacture : émission et affichage de la facture d'une commande PAYÉE.
// Règles : une seule facture par commande (idempotent) ; numéro F-<année>-<séquence sur 5 chiffres>, unique,
// chronologique et CONTINU dans l'année (une commande annulée ne consomme aucun numéro) ;
// mentions figées à l'émission : date, lieu, banque débitée, débiteur ; montants repris de la commande, jamais du catalogue ;
// visible par son propriétaire et par un administrateur.
final class GenererFactureHandler
{
    public function __construct(private PDO $db) {}

    /** Émet la facture si elle n'existe pas. @return array{ok:bool,erreur:?string,facture:?array} */
    public function emettre(int $commandeId, DateTimeImmutable $now, string $banque = 'Banque simulée'): array
    {
        $commande = (new CommandeApi($this->db))->commande($commandeId);
        if (!$commande) {
            return ['ok' => false, 'erreur' => 'Commande introuvable.', 'facture' => null];
        }
        if ($commande['statut'] !== 'payee') {
            return ['ok' => false, 'erreur' => 'Seule une commande payée peut être facturée.', 'facture' => null];
        }
        $existante = $this->facture($commandeId);
        if (!$existante) {
            $annee = (int)$now->format('Y');
            $s = $this->db->prepare('SELECT COALESCE(MAX(sequence), 0) + 1 FROM facture WHERE annee = ?');
            $s->execute([$annee]);
            $sequence = (int)$s->fetchColumn();
            $debiteur = (new MembreApi($this->db))->nom($commande['membre_id']) ?? 'Client inconnu';
            $this->db->prepare('INSERT INTO facture (commande_id, annee, sequence, numero, total_centimes, emise_le, lieu, banque, debiteur) VALUES (?,?,?,?,?,?,?,?,?)')
                ->execute([$commandeId, $annee, $sequence, sprintf('F-%d-%05d', $annee, $sequence), $commande['total_centimes'], $now->format('Y-m-d H:i:s'), Club::lieu(), $banque, $debiteur]);
            $existante = $this->facture($commandeId);
        }
        return ['ok' => true, 'erreur' => null, 'facture' => $existante];
    }

    /** Facture d'une commande, avec ses lignes, pour son propriétaire ou un administrateur. @return array{ok:bool,erreur:?string,facture:?array,commande:?array,client:?string} */
    public function voir(int $commandeId, int $membreId, bool $admin, DateTimeImmutable $now): array
    {
        $commande = (new CommandeApi($this->db))->commande($commandeId);
        if (!$commande || (!$admin && $commande['membre_id'] !== $membreId)) {
            return ['ok' => false, 'erreur' => 'Facture introuvable.', 'facture' => null, 'commande' => null, 'client' => null];
        }
        $r = $this->emettre($commandeId, $now);
        if (!$r['ok']) {
            return $r + ['commande' => null, 'client' => null];
        }
        return ['ok' => true, 'erreur' => null, 'facture' => $r['facture'], 'commande' => $commande, 'client' => $r['facture']['debiteur']];
    }

    private function facture(int $commandeId): ?array
    {
        $s = $this->db->prepare('SELECT id, commande_id, numero, total_centimes, emise_le, lieu, banque, debiteur FROM facture WHERE commande_id = ?');
        $s->execute([$commandeId]);
        return $s->fetch() ?: null;
    }
}
