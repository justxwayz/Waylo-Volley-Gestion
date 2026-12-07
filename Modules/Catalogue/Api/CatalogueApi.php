<?php
// INTERFACE PUBLIQUE du module Catalogue : la seule porte d'entrée pour les autres modules.
// Personne d'autre ne lit la table `produit`.
final class CatalogueApi
{
    public const CATEGORIES = ['maillot' => 'Maillots', 'vetement' => 'Vêtements', 'equipement' => 'Équipement', 'goodies' => 'Goodies'];

    public function __construct(private PDO $db) {}

    /** @return array{id:int,nom:string,description:string,categorie:string,prix_centimes:int,stock:int,actif:bool}|null */
    public function produit(int $id): ?array
    {
        $s = $this->db->prepare('SELECT id, nom, description, categorie, prix_centimes, stock, actif FROM produit WHERE id = ?');
        $s->execute([$id]);
        $p = $s->fetch();
        if (!$p) {
            return null;
        }
        return ['id' => (int)$p['id'], 'nom' => $p['nom'], 'description' => $p['description'], 'categorie' => $p['categorie'],
                'prix_centimes' => (int)$p['prix_centimes'], 'stock' => (int)$p['stock'], 'actif' => (bool)$p['actif']];
    }

    /** Retire du stock de façon atomique : faux (rien n'est modifié) si le stock est insuffisant. */
    public function retirerStock(int $produitId, int $quantite): bool
    {
        $s = $this->db->prepare('UPDATE produit SET stock = stock - :q WHERE id = :id AND actif = 1 AND stock >= :q2');
        $s->execute([':q' => $quantite, ':id' => $produitId, ':q2' => $quantite]);
        return $s->rowCount() === 1;
    }
}
