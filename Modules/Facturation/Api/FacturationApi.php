<?php
// INTERFACE PUBLIQUE du module Facturation : les autres modules demandent l'émission d'une facture, rien d'autre.
final class FacturationApi
{
    public function __construct(private PDO $db) {}

    /** @return array{ok:bool,erreur:?string,facture:?array} */
    public function emettre(int $commandeId, DateTimeImmutable $now, string $banque = 'Banque simulée'): array
    {
        return (new GenererFactureHandler($this->db))->emettre($commandeId, $now, $banque);
    }
}
