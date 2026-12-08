<?php
// Aide commune aux tests : base SQLite en mémoire avec le même schéma (version portable).
require_once __DIR__ . '/../Shared/autoload.php';

final class TestDb
{
    public static function make(string $dsn = 'sqlite::memory:'): PDO
    {
        $db = new PDO($dsn);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $db->exec("CREATE TABLE membre (id INTEGER PRIMARY KEY AUTOINCREMENT, nom TEXT, email TEXT UNIQUE, mot_de_passe TEXT, role TEXT DEFAULT 'membre', actif INTEGER DEFAULT 1, poste TEXT NULL, numero_maillot INTEGER NULL, cree_le TEXT)");
        $db->exec("CREATE TABLE seance (id INTEGER PRIMARY KEY AUTOINCREMENT, titre TEXT, debut TEXT, fin TEXT, lieu TEXT, statut TEXT DEFAULT 'prevue', type TEXT DEFAULT 'technique', entraineur_id INTEGER NULL, cree_le TEXT)");
        $db->exec("CREATE TABLE presence (id INTEGER PRIMARY KEY AUTOINCREMENT, membre_id INTEGER, seance_id INTEGER, reponse TEXT, reponse_le TEXT, presence_reelle TEXT NULL, UNIQUE(membre_id, seance_id))");
        $db->exec("CREATE TABLE evenement (id INTEGER PRIMARY KEY AUTOINCREMENT, titre TEXT, description TEXT NULL, debut TEXT, fin TEXT, lieu TEXT, date_limite TEXT, statut TEXT DEFAULT 'prevu', cree_le TEXT)");
        $db->exec('CREATE TABLE inscription_evenement (id INTEGER PRIMARY KEY AUTOINCREMENT, membre_id INTEGER, evenement_id INTEGER, inscrit_le TEXT, UNIQUE(membre_id, evenement_id))');
        $db->exec('CREATE TABLE tentative_connexion (email TEXT PRIMARY KEY, echecs INTEGER DEFAULT 0, niveau INTEGER DEFAULT 0, bloque_jusqu TEXT NULL, maj_le TEXT)');
        $db->exec("CREATE TABLE produit (id INTEGER PRIMARY KEY AUTOINCREMENT, nom TEXT, description TEXT DEFAULT '', categorie TEXT, prix_centimes INTEGER, stock INTEGER DEFAULT 0, actif INTEGER DEFAULT 1, cree_le TEXT)");
        $db->exec('CREATE TABLE panier_ligne (membre_id INTEGER, produit_id INTEGER, quantite INTEGER, PRIMARY KEY (membre_id, produit_id))');
        $db->exec("CREATE TABLE commande (id INTEGER PRIMARY KEY AUTOINCREMENT, membre_id INTEGER, statut TEXT DEFAULT 'en_attente', total_centimes INTEGER, passee_le TEXT)");
        $db->exec('CREATE TABLE commande_ligne (id INTEGER PRIMARY KEY AUTOINCREMENT, commande_id INTEGER, produit_id INTEGER, nom_produit TEXT, prix_unitaire_centimes INTEGER, quantite INTEGER)');
        $db->exec('CREATE TABLE paiement (id INTEGER PRIMARY KEY AUTOINCREMENT, commande_id INTEGER, montant_centimes INTEGER, statut TEXT, reference TEXT, tente_le TEXT)');
        $db->exec('CREATE TABLE facture (id INTEGER PRIMARY KEY AUTOINCREMENT, commande_id INTEGER UNIQUE, annee INTEGER, sequence INTEGER, numero TEXT UNIQUE, total_centimes INTEGER, emise_le TEXT, lieu TEXT, banque TEXT, debiteur TEXT, UNIQUE(annee, sequence))');
        return $db;
    }

    public static function produit(PDO $db, string $nom = 'Maillot domicile', int $prix = 3500, int $stock = 10, string $categorie = 'maillot', int $actif = 1): int
    {
        $db->prepare('INSERT INTO produit (nom,description,categorie,prix_centimes,stock,actif,cree_le) VALUES (?,?,?,?,?,?,?)')
           ->execute([$nom, '', $categorie, $prix, $stock, $actif, '2026-01-01 00:00:00']);
        return (int)$db->lastInsertId();
    }

    public static function membre(PDO $db, string $nom, string $role = 'membre', int $actif = 1, string $mdp = 'secret123', ?string $poste = null, ?int $numero = null): int
    {
        $email = strtolower($nom) . '@test.local';
        $db->prepare('INSERT INTO membre (nom,email,mot_de_passe,role,actif,poste,numero_maillot,cree_le) VALUES (?,?,?,?,?,?,?,?)')
           ->execute([$nom, $email, password_hash($mdp, PASSWORD_DEFAULT), $role, $actif, $poste, $numero, '2026-01-01 00:00:00']);
        return (int)$db->lastInsertId();
    }

    public static function seance(PDO $db, string $debut, string $statut = 'prevue', string $titre = 'Entrainement', string $type = 'technique', ?int $entraineur = null): int
    {
        $fin = (new DateTimeImmutable($debut))->modify('+2 hours')->format('Y-m-d H:i:s');
        $db->prepare('INSERT INTO seance (titre,debut,fin,lieu,statut,type,entraineur_id,cree_le) VALUES (?,?,?,?,?,?,?,?)')
           ->execute([$titre, $debut, $fin, 'Gymnase', $statut, $type, $entraineur, '2026-01-01 00:00:00']);
        return (int)$db->lastInsertId();
    }

    public static function evenement(PDO $db, string $debut, string $limite, string $statut = 'prevu', string $titre = 'Tournoi'): int
    {
        $fin = (new DateTimeImmutable($debut))->modify('+4 hours')->format('Y-m-d H:i:s');
        $db->prepare('INSERT INTO evenement (titre,description,debut,fin,lieu,date_limite,statut,cree_le) VALUES (?,?,?,?,?,?,?,?)')
           ->execute([$titre, 'desc', $debut, $fin, 'Salle', $limite, $statut, '2026-01-01 00:00:00']);
        return (int)$db->lastInsertId();
    }

    public static function ctx(PDO $db, ?array $user = null, string $now = '2026-03-10 12:00:00', array $post = [], array $get = []): Context
    {
        $s = Session::memory();
        if ($user) {
            $s->login($user);
        }
        return new Context($db, $s, new DateTimeImmutable($now), $get, $post, $post ? 'POST' : 'GET');
    }
}

final class T
{
    public static int $fail = 0;
    public static int $pass = 0;

    public static function check(bool $ok, string $label): void
    {
        $ok ? self::$pass++ : self::$fail++;
        echo ($ok ? '  OK   ' : '  FAIL ') . $label . "\n";
    }
}
