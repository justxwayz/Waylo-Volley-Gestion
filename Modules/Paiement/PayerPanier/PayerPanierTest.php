<?php
$db = TestDb::make();
$lea = TestDb::membre($db, 'Lea');
$maillot = TestDb::produit($db, 'Maillot', 3500, 5);
$gourde = TestDb::produit($db, 'Gourde', 800, 2, 'goodies');
$api = new CommandeApi($db);
$now = new DateTimeImmutable('2026-03-10 12:00:00');
$h = new PayerPanierHandler($db);
$n = fn(string $sql) => (int)$db->query($sql)->fetchColumn();

T::check(!$h->handle($lea, $now)['ok'], 'panier vide : refusé');

$api->fixerQuantite($lea, $maillot, 2);
$api->fixerQuantite($lea, $gourde, 1);
$r = $h->handle($lea, $now);
T::check($r['ok'], 'paiement accepté');
T::check($n('SELECT stock FROM produit WHERE id = ' . $maillot) === 3 && $n('SELECT stock FROM produit WHERE id = ' . $gourde) === 1, 'stock décrémenté');
T::check($api->commande($r['commande_id'])['statut'] === 'payee' && $api->commande($r['commande_id'])['total_centimes'] === 7800, 'commande payée, total 78,00 €');
T::check(!$api->lignesPanier($lea), 'panier vidé après paiement');
T::check($n('SELECT COUNT(*) FROM facture WHERE commande_id = ' . $r['commande_id']) === 1, 'facture émise automatiquement');
T::check($n("SELECT COUNT(*) FROM facture WHERE commande_id = " . $r['commande_id'] . " AND banque = 'Banque simulée' AND debiteur <> ''") === 1, 'facture : banque débitée et débiteur renseignés');
T::check($db->query('SELECT statut FROM paiement')->fetchColumn() === 'accepte', 'paiement tracé (accepté)');

// stock insuffisant
$api->fixerQuantite($lea, $gourde, 5);
$r = $h->handle($lea, $now);
T::check(!$r['ok'] && str_contains($r['erreur'], 'Stock insuffisant') && $n('SELECT COUNT(*) FROM commande') === 1, 'stock insuffisant : aucune commande créée');
$api->viderPanier($lea);

// refus du prestataire (au-dessus du plafond) : panier conservé, commande annulée, stock intact
$gros = TestDb::produit($db, 'Lot de 20 maillots', 60000, 1);
$api->fixerQuantite($lea, $gros, 1);
$r = $h->handle($lea, $now);
T::check(!$r['ok'] && str_contains($r['erreur'], 'Paiement refusé'), 'paiement refusé au-dessus du plafond');
T::check($api->quantiteDansPanier($lea, $gros) === 1 && $n('SELECT stock FROM produit WHERE id = ' . $gros) === 1, 'refus : panier conservé, stock intact');
T::check($db->query("SELECT statut FROM commande WHERE id = " . $n('SELECT MAX(id) FROM commande'))->fetchColumn() === 'annulee' && $n("SELECT COUNT(*) FROM paiement WHERE statut = 'refuse'") === 1, 'refus : commande annulée et tentative tracée');
T::check($n('SELECT COUNT(*) FROM facture') === 1, 'refus : aucune facture');

// course sur le dernier exemplaire : le stock tombe à 0 entre le contrôle et le débit => rien n'est débité
$rare = TestDb::produit($db, 'Maillot collector', 5000, 1);
$api->viderPanier($lea);
$api->fixerQuantite($lea, $rare, 1);
$prestataireVole = new class($db, $rare) implements PrestatairePaiement {
    public function __construct(private PDO $db, private int $id) {}
    public function encaisser(int $m, string $c): array { $this->db->exec('UPDATE produit SET stock = 0 WHERE id = ' . $this->id); return ['accepte' => true, 'reference' => 'X', 'motif' => null]; }
};
$r = (new PayerPanierHandler($db, $prestataireVole))->handle($lea, $now);
T::check(!$r['ok'] && $n('SELECT COUNT(*) FROM commande') === 2 && $api->quantiteDansPanier($lea, $rare) === 1, 'rupture pendant le paiement : transaction annulée, panier conservé');

// route
$ctx = TestDb::ctx($db, ['id' => $lea, 'nom' => 'Lea', 'role' => 'membre'], '2026-03-10 12:00:00', ['csrf' => 'x']);
T::check(Router::dispatch($ctx, 'panier/payer')->status === 400, 'POST sans jeton CSRF valide refusé');
T::check(Router::dispatch(TestDb::ctx($db, ['id' => $lea, 'nom' => 'Lea', 'role' => 'membre']), 'panier/payer')->status === 302, 'GET : simple redirection, aucun paiement');
