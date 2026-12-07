<?php
// SLICE CreerProduit (admin) : ajouter un article à la boutique du club.
// Règles : nom obligatoire (120 max), catégorie connue, prix > 0 et en euros (2 décimales max), stock entier >= 0.
final class CreerProduitHandler
{
    public function __construct(private PDO $db) {}

    /** @return array{ok:bool,erreur:?string,id:?int} */
    public function handle(string $nom, string $description, string $categorie, string $prix, string $stock, DateTimeImmutable $now): array
    {
        $nom = trim($nom);
        $description = trim($description);
        if ($nom === '' || mb_strlen($nom) > 120) {
            return self::ko('Le nom est obligatoire (120 caractères max).');
        }
        if (mb_strlen($description) > 500) {
            return self::ko('Description : 500 caractères max.');
        }
        if (!isset(CatalogueApi::CATEGORIES[$categorie])) {
            return self::ko('Catégorie inconnue.');
        }
        $centimes = Prix::enCentimes($prix);
        if ($centimes === null || $centimes <= 0) {
            return self::ko('Prix invalide (ex. 35 ou 35,50).');
        }
        if (!preg_match('/^\d{1,5}$/', trim($stock))) {
            return self::ko('Le stock doit être un nombre entier positif ou nul.');
        }
        $this->db->prepare('INSERT INTO produit (nom, description, categorie, prix_centimes, stock, actif, cree_le) VALUES (?,?,?,?,?,1,?)')
            ->execute([$nom, $description, $categorie, $centimes, (int)$stock, $now->format('Y-m-d H:i:s')]);
        return ['ok' => true, 'erreur' => null, 'id' => (int)$this->db->lastInsertId()];
    }

    private static function ko(string $e): array
    {
        return ['ok' => false, 'erreur' => $e, 'id' => null];
    }
}
