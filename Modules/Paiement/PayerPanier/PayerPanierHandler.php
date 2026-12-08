<?php
// SLICE PayerPanier : transforme le panier du membre en commande payée.
// Déroulé : contrôle du stock -> commande « en attente » (prix figés) -> prestataire de paiement
//   refusé  : paiement tracé, commande annulée, panier conservé ;
//   accepté : stock retiré, commande « payée », panier vidé, facture émise (le tout dans UNE transaction).
// Les autres modules ne sont appelés que par leur Api : CommandeApi, CatalogueApi, FacturationApi.
final class PayerPanierHandler
{
    private CommandeApi $commandes;
    private CatalogueApi $catalogue;
    private FacturationApi $facturation;

    public function __construct(private PDO $db, private ?PrestatairePaiement $prestataire = null)
    {
        $this->commandes = new CommandeApi($db);
        $this->catalogue = new CatalogueApi($db);
        $this->facturation = new FacturationApi($db);
        $this->prestataire ??= new PrestataireSimule();
    }

    /** @return array{ok:bool,erreur:?string,commande_id:?int} */
    public function handle(int $membreId, DateTimeImmutable $now): array
    {
        $lignes = $this->commandes->lignesPanier($membreId);
        if (!$lignes) {
            return self::ko('Votre panier est vide.');
        }
        foreach ($lignes as $l) {
            if ($l['quantite'] > $l['stock']) {
                return self::ko('Stock insuffisant pour « ' . $l['nom'] . ' » (disponible : ' . $l['stock'] . ').');
            }
        }
        $total = $this->commandes->totalCentimes($lignes);

        $this->db->beginTransaction();
        try {
            $commandeId = $this->commandes->creerCommande($membreId, $lignes, $now);
            $res = $this->prestataire->encaisser($total, (string)$commandeId);
            $this->db->prepare('INSERT INTO paiement (commande_id, montant_centimes, statut, reference, tente_le) VALUES (?,?,?,?,?)')
                ->execute([$commandeId, $total, $res['accepte'] ? 'accepte' : 'refuse', $res['reference'], $now->format('Y-m-d H:i:s')]);
            if (!$res['accepte']) {
                $this->commandes->changerStatut($commandeId, 'annulee');
                $this->db->commit();
                return self::ko('Paiement refusé. ' . ($res['motif'] ?? '') . ' Votre panier est conservé.');
            }
            foreach ($lignes as $l) {
                if (!$this->catalogue->retirerStock($l['produit_id'], $l['quantite'])) {
                    $this->db->rollBack();
                    return self::ko('« ' . $l['nom'] . ' » vient de passer en rupture : rien n\'a été débité.');
                }
            }
            $this->commandes->changerStatut($commandeId, 'payee');
            $this->commandes->viderPanier($membreId);
            $this->facturation->emettre($commandeId, $now, $res['banque']);
            $this->db->commit();
            return ['ok' => true, 'erreur' => null, 'commande_id' => $commandeId];
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    private static function ko(string $e): array
    {
        return ['ok' => false, 'erreur' => $e, 'commande_id' => null];
    }
}
