<?php
// SLICE ListerProduits : la vitrine de la boutique, filtrable par catégorie. Les produits retirés (inactifs) ne sont pas listés.
final class ListerProduitsHandler
{
    public function __construct(private PDO $db) {}

    /** @return array{produits:array,categorie:string} */
    public function handle(string $categorie): array
    {
        $categorie = isset(CatalogueApi::CATEGORIES[$categorie]) ? $categorie : '';
        $sql = 'SELECT id, nom, description, categorie, prix_centimes, stock FROM produit WHERE actif = 1'
             . ($categorie !== '' ? ' AND categorie = :c' : '') . ' ORDER BY CASE categorie WHEN \'maillot\' THEN 1 WHEN \'vetement\' THEN 2 WHEN \'equipement\' THEN 3 ELSE 4 END, nom';
        $s = $this->db->prepare($sql);
        $s->execute($categorie !== '' ? [':c' => $categorie] : []);
        return ['produits' => $s->fetchAll(), 'categorie' => $categorie];
    }
}
