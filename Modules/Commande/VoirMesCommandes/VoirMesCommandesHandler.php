<?php
// SLICE VoirMesCommandes : historique des commandes du membre, avec lien vers la facture des commandes payées.
final class VoirMesCommandesHandler
{
    public function __construct(private PDO $db) {}

    public function handle(int $membreId): array
    {
        return (new CommandeApi($this->db))->commandesDe($membreId);
    }
}
