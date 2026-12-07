<?php
// SLICE AjouterAuPanier : un membre met un article dans son panier.
// Règles : produit en vente, quantité de 1 à 10, jamais plus que le stock (en comptant ce qui est déjà au panier).
final class AjouterAuPanierHandler
{
    private CatalogueApi $catalogue;
    private CommandeApi $commandes;

    public function __construct(PDO $db)
    {
        $this->catalogue = new CatalogueApi($db);
        $this->commandes = new CommandeApi($db);
    }

    /** @return array{ok:bool,erreur:?string} */
    public function handle(int $membreId, int $produitId, int $quantite): array
    {
        $p = $this->catalogue->produit($produitId);
        if (!$p || !$p['actif']) {
            return ['ok' => false, 'erreur' => 'Cet article n\'est plus en vente.'];
        }
        if ($quantite < 1 || $quantite > CommandeApi::QUANTITE_MAX) {
            return ['ok' => false, 'erreur' => 'Quantité : de 1 à ' . CommandeApi::QUANTITE_MAX . '.'];
        }
        if ($p['stock'] <= 0) {
            return ['ok' => false, 'erreur' => 'Article en rupture de stock.'];
        }
        $total = $this->commandes->quantiteDansPanier($membreId, $produitId) + $quantite;
        if ($total > min($p['stock'], CommandeApi::QUANTITE_MAX)) {
            return ['ok' => false, 'erreur' => 'Quantité indisponible : stock de ' . $p['stock'] . ' (maximum ' . CommandeApi::QUANTITE_MAX . ' par article).'];
        }
        $this->commandes->fixerQuantite($membreId, $produitId, $total);
        return ['ok' => true, 'erreur' => null];
    }
}
