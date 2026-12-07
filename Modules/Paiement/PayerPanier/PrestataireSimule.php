<?php
// Prestataire SIMULÉ (démo, tests) : aucune donnée bancaire, aucun appel réseau.
// Refuse tout paiement supérieur au plafond pour pouvoir démontrer le cas d'échec.
final class PrestataireSimule implements PrestatairePaiement
{
    public const PLAFOND_CENTIMES = 50000;

    public function encaisser(int $montantCentimes, string $commande): array
    {
        if ($montantCentimes > self::PLAFOND_CENTIMES) {
            return ['accepte' => false, 'reference' => 'SIM-' . $commande . '-REFUS', 'motif' => 'Montant supérieur au plafond de ' . Prix::format(self::PLAFOND_CENTIMES) . '.'];
        }
        return ['accepte' => true, 'reference' => 'SIM-' . $commande, 'motif' => null];
    }
}
