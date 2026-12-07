<?php
// Port vers un prestataire de paiement : le code métier ne connaît que cette interface.
// Brancher un vrai prestataire plus tard = écrire une autre implémentation, sans toucher à la slice.
interface PrestatairePaiement
{
    /** @return array{accepte:bool,reference:string,motif:?string} */
    public function encaisser(int $montantCentimes, string $commande): array;
}
