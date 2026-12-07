<?php
// SLICE RetirerDuPanier : retire un article du panier du membre connecté (jamais celui d'un autre).
final class RetirerDuPanierHandler
{
    public function __construct(private PDO $db) {}

    public function handle(int $membreId, int $produitId): bool
    {
        $api = new CommandeApi($this->db);
        if ($api->quantiteDansPanier($membreId, $produitId) === 0) {
            return false;
        }
        $api->retirer($membreId, $produitId);
        return true;
    }
}
