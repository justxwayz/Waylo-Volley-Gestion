<?php
// INTERFACE PUBLIQUE du module Commande (panier et commandes). Les autres modules ne lisent jamais
// `panier_ligne`, `commande` ni `commande_ligne` : ils passent par cette classe.
// Le catalogue, lui, n'est connu que par CatalogueApi.
final class CommandeApi
{
    public const QUANTITE_MAX = 10;

    private CatalogueApi $catalogue;

    public function __construct(private PDO $db)
    {
        $this->catalogue = new CatalogueApi($db);
    }

    /** Panier d'un membre, avec les prix ACTUELS du catalogue. @return array<int,array{produit_id:int,nom:string,prix_centimes:int,quantite:int,stock:int,sous_total:int}> */
    public function lignesPanier(int $membreId): array
    {
        $s = $this->db->prepare('SELECT produit_id, quantite FROM panier_ligne WHERE membre_id = ? ORDER BY produit_id');
        $s->execute([$membreId]);
        $lignes = [];
        foreach ($s->fetchAll() as $l) {
            $p = $this->catalogue->produit((int)$l['produit_id']);
            if (!$p || !$p['actif']) {
                continue;                       // produit retiré de la vente : ignoré
            }
            $q = (int)$l['quantite'];
            $lignes[] = ['produit_id' => $p['id'], 'nom' => $p['nom'], 'prix_centimes' => $p['prix_centimes'], 'quantite' => $q,
                         'stock' => $p['stock'], 'sous_total' => $p['prix_centimes'] * $q];
        }
        return $lignes;
    }

    public function totalCentimes(array $lignes): int
    {
        return array_sum(array_column($lignes, 'sous_total'));
    }

    public function quantiteDansPanier(int $membreId, int $produitId): int
    {
        $s = $this->db->prepare('SELECT quantite FROM panier_ligne WHERE membre_id = ? AND produit_id = ?');
        $s->execute([$membreId, $produitId]);
        return (int)$s->fetchColumn();
    }

    public function fixerQuantite(int $membreId, int $produitId, int $quantite): void
    {
        if ($quantite <= 0) {
            $this->retirer($membreId, $produitId);
            return;
        }
        if ($this->quantiteDansPanier($membreId, $produitId) > 0) {
            $this->db->prepare('UPDATE panier_ligne SET quantite = ? WHERE membre_id = ? AND produit_id = ?')->execute([$quantite, $membreId, $produitId]);
        } else {
            $this->db->prepare('INSERT INTO panier_ligne (membre_id, produit_id, quantite) VALUES (?,?,?)')->execute([$membreId, $produitId, $quantite]);
        }
    }

    public function retirer(int $membreId, int $produitId): void
    {
        $this->db->prepare('DELETE FROM panier_ligne WHERE membre_id = ? AND produit_id = ?')->execute([$membreId, $produitId]);
    }

    public function viderPanier(int $membreId): void
    {
        $this->db->prepare('DELETE FROM panier_ligne WHERE membre_id = ?')->execute([$membreId]);
    }

    /** Crée une commande « en attente » à partir de lignes de panier ; les prix sont figés à cet instant. */
    public function creerCommande(int $membreId, array $lignes, DateTimeImmutable $now): int
    {
        $this->db->prepare('INSERT INTO commande (membre_id, statut, total_centimes, passee_le) VALUES (?,?,?,?)')
            ->execute([$membreId, 'en_attente', $this->totalCentimes($lignes), $now->format('Y-m-d H:i:s')]);
        $id = (int)$this->db->lastInsertId();
        $st = $this->db->prepare('INSERT INTO commande_ligne (commande_id, produit_id, nom_produit, prix_unitaire_centimes, quantite) VALUES (?,?,?,?,?)');
        foreach ($lignes as $l) {
            $st->execute([$id, $l['produit_id'], $l['nom'], $l['prix_centimes'], $l['quantite']]);
        }
        return $id;
    }

    public function changerStatut(int $commandeId, string $statut): void
    {
        if (!in_array($statut, ['en_attente', 'payee', 'annulee'], true)) {
            throw new InvalidArgumentException('Statut de commande inconnu.');
        }
        $this->db->prepare('UPDATE commande SET statut = ? WHERE id = ?')->execute([$statut, $commandeId]);
    }

    /** @return array{id:int,membre_id:int,statut:string,total_centimes:int,passee_le:string,lignes:array}|null */
    public function commande(int $id): ?array
    {
        $s = $this->db->prepare('SELECT id, membre_id, statut, total_centimes, passee_le FROM commande WHERE id = ?');
        $s->execute([$id]);
        $c = $s->fetch();
        if (!$c) {
            return null;
        }
        $l = $this->db->prepare('SELECT produit_id, nom_produit AS nom, prix_unitaire_centimes AS prix_centimes, quantite FROM commande_ligne WHERE commande_id = ? ORDER BY id');
        $l->execute([$id]);
        $lignes = array_map(fn($x) => ['produit_id' => (int)$x['produit_id'], 'nom' => $x['nom'], 'prix_centimes' => (int)$x['prix_centimes'],
                                         'quantite' => (int)$x['quantite'], 'sous_total' => (int)$x['prix_centimes'] * (int)$x['quantite']], $l->fetchAll());
        return ['id' => (int)$c['id'], 'membre_id' => (int)$c['membre_id'], 'statut' => $c['statut'],
                'total_centimes' => (int)$c['total_centimes'], 'passee_le' => $c['passee_le'], 'lignes' => $lignes];
    }

    /** Commandes d'un membre, la plus récente d'abord. @return array<int,array> */
    public function commandesDe(int $membreId): array
    {
        $s = $this->db->prepare('SELECT id FROM commande WHERE membre_id = ? AND statut <> ? ORDER BY passee_le DESC, id DESC');
        $s->execute([$membreId, 'annulee']);
        return array_map(fn($r) => $this->commande((int)$r['id']), $s->fetchAll());
    }
}
