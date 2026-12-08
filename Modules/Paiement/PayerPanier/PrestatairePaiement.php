<?php
// Port vers un prestataire de paiement : le code métier ne connaît que cette interface.
// Brancher un vrai prestataire plus tard = écrire une autre implémentation, sans toucher à la slice.
interface PrestatairePaiement
{
    /** @return array{accepte:bool,reference:string,motif:?string,banque:string} banque = établissement débité */
    public function encaisser(int $montantCentimes, string $commande): array;
}
