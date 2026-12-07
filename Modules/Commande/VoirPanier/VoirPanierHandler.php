<?php
// SLICE VoirPanier : le panier du membre connecté, au prix actuel du catalogue.
final class VoirPanierHandler
{
    public function __construct(private PDO $db) {}

    /** @return array{lignes:array,total:int} */
    public function handle(int $membreId): array
    {
        $api = new CommandeApi($this->db);
        $lignes = $api->lignesPanier($membreId);
        return ['lignes' => $lignes, 'total' => $api->totalCentimes($lignes)];
    }
}
