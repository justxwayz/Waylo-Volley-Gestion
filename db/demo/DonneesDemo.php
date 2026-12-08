<?php
// Jeu de données de démonstration : UNE seule source pour le seed MySQL (db/02-seed.sql), les tests et l'aperçu.
//
//  - Toutes les dates sont exprimées en minutes depuis le LUNDI de la semaine courante : la démo reste "vivante"
//    quel que soit le jour où la base est créée (les séances passées sont pointées, les futures attendent des réponses).
//  - Génération déterministe (graine fixe) et cohérente : chaque joueur a une assiduité propre ; une réponse "absent"
//    annoncée à l'avance donne un "excusé", une absence sans prévenir donne un "absent", etc.
//  - Ne jamais l'utiliser sur une vraie base de club : il crée des comptes de démonstration.
final class DonneesDemo
{
    public const HASH_ADMIN  = '$2y$10$Li82KIM3ysQTR/xLXDSYiOdHHOg2Ftih.xF5PUk2D.vDa5EkqcA5W';   // admin1234
    public const HASH_COACH  = '$2y$10$x9DWX2/.LaCJif3rM69ojeZpUNU1I8YPLs7jUZJd4.ML9dCTwTfca';   // coach1234
    public const HASH_MEMBRE = '$2y$10$.PY4V3EWAu1aSB6ZnuQY1Oviks6PsT/K4IhAfrjCUUgLXt6HuhiDW';  // membre1234

    private const GRAINE = 20261207;

    /** nom, description, catégorie, prix en centimes, stock initial (avant les commandes de démo) */
    private const PRODUITS = [
        ['Maillot domicile 2026-27', 'Maillot bleu du club, floquage numéro en option, coupe sport.', 'maillot', 3900, 30],
        ['Maillot extérieur 2026-27', 'Maillot blanc et marine, tissu respirant.', 'maillot', 3900, 25],
        ['Maillot libéro', 'Maillot de libéro, coloris contrastant.', 'maillot', 4200, 6],
        ['Sweat à capuche Waylo', 'Sweat molletonné, logo brodé.', 'vetement', 4500, 20],
        ['Short de match', 'Short léger bleu marine.', 'vetement', 2400, 24],
        ['Veste d\'échauffement', 'Veste zippée pour le bord de terrain.', 'vetement', 5900, 3],
        ['Genouillères (paire)', 'Protection des genoux, taille unique.', 'equipement', 2200, 18],
        ['Sac de sport Waylo', 'Sac 40 L avec compartiment chaussures.', 'equipement', 3400, 12],
        ['Ballon d\'entraînement', 'Ballon de volley taille 5, usage salle.', 'equipement', 2900, 15],
        ['Gourde isotherme', 'Gourde inox 600 ml, logo du club.', 'goodies', 1500, 40],
        ['Bonnet du club', 'Bonnet bleu et blanc.', 'goodies', 1200, 0],
        ['Lot de 3 autocollants', 'Autocollants logo et ballon.', 'goodies', 400, 60],
    ];

    /** membre, jours depuis le lundi (négatif = passé), [produit n° (1 = premier), quantité]... */
    private const COMMANDES = [
        [4,  -20, [[1, 1], [10, 1]]],
        [5,  -16, [[4, 1]]],
        [6,  -9,  [[2, 1], [7, 1], [12, 1]]],
        [8,  -6,  [[9, 2]]],
        [12, -2,  [[1, 1], [5, 1]]],
        [4,  -1,  [[3, 1]]],
    ];
    private const SEMAINE_MIN = 10080;

    /** nom, email, rôle, poste, numéro, assiduité (probabilité de venir), propension au retard */
    private const PERSONNES = [
        ['Sophie Marchand', 'admin@waylo.local',          'admin',  null,                1,  0, 0],
        ['Julien Roche',    'coach@waylo.local',          'coach',  null,                2,  0, 0],
        ['Nadia Benali',    'nadia.benali@waylo.local',   'coach',  null,                3,  0, 0],
        ['Léa Fontaine',    'joueur@waylo.local',         'membre', 'passeur',           7,  95, 4],
        ['Hugo Laurent',    'hugo.laurent@waylo.local',   'membre', 'passeur',           2,  85, 8],
        ['Camille Girard',  'camille.girard@waylo.local', 'membre', 'reception_attaque', 9,  90, 5],
        ['Mathis Bernard',  'mathis.bernard@waylo.local', 'membre', 'reception_attaque', 11, 75, 18],
        ['Inès Lefebvre',   'ines.lefebvre@waylo.local',  'membre', 'reception_attaque', 14, 80, 7],
        ['Théo Dubois',     'theo.dubois@waylo.local',    'membre', 'reception_attaque', 5,  60, 22],
        ['Manon Petit',     'manon.petit@waylo.local',    'membre', 'central',           4,  92, 3],
        ['Antoine Roux',    'antoine.roux@waylo.local',   'membre', 'central',           8,  70, 12],
        ['Chloé Vincent',   'chloe.vincent@waylo.local',  'membre', 'central',           13, 85, 6],
        ['Lucas Moreau',    'lucas.moreau@waylo.local',   'membre', 'central',           15, 80, 9],
        ['Maxime Faure',    'maxime.faure@waylo.local',   'membre', 'pointu',            10, 88, 5],
        ['Sarah Mercier',   'sarah.mercier@waylo.local',  'membre', 'pointu',            3,  78, 10],
        ['Nathan Clément',  'nathan.clement@waylo.local', 'membre', 'libero',            1,  93, 2],
        ['Emma Garnier',    'emma.garnier@waylo.local',   'membre', 'libero',            6,  82, 8],
    ];

    private const THEMES_TECHNIQUE = ['Réception et passe', 'Service et attaque', 'Défense et relance', 'Bloc et contre', 'Attaque en zone 4', 'Construction du jeu'];
    private const THEMES_JEU = ['Opposition 6 contre 6', 'Systèmes de réception', 'Jeu à 4 contre 4', 'Situations de fin de set'];
    private const ADVERSAIRES = ['AS Vallée Volley', 'Volley Ball des Lilas', 'Espérance Volley', 'US Rivages', 'Sporting Marne Volley', 'VBC Plaine-Saint-Denis'];

    /** semaine, jour (0 = lundi), heure début, heure fin, lieu, titre, description, limite (semaine, jour, heure), nb d'inscrits */
    private const EVENEMENTS = [
        [-13, 4, '19:30', '23:00', 'Club-house', 'Soirée de rentrée', 'Retrouvailles, présentation des équipes et buffet partagé.', [-13, 3, '20:00'], 11],
        [-10, 4, '19:00', '21:00', 'Salle des fêtes de la mairie', 'Assemblée générale', 'Bilan de la saison, budget, élection du bureau.', [-10, 2, '20:00'], 12],
        [-6, 5, '09:00', '18:00', 'Complexe sportif des Lilas', 'Tournoi inter-clubs d\'automne', 'Tournoi amical en poules, six clubs invités.', [-6, 1, '20:00'], 10],
        [1, 4, '20:00', '23:30', 'Restaurant Le Filet', 'Repas de fin d\'année', 'Dîner du club avant la trêve des fêtes.', [0, 4, '20:00'], 9],
        [1, 5, '09:00', '18:00', 'Salle Pierre-de-Coubertin', 'Tournoi de Noël', 'Tournoi interne en équipes mixtes, tenue de rechange conseillée.', [0, 2, '20:00'], 11],
        [4, 4, '20:30', '22:30', 'Club-house', 'Galette des rois', 'Moment convivial après l\'entraînement de reprise.', [4, 2, '20:00'], 5],
        [6, 5, '09:30', '17:00', 'Gymnase Jean-Moulin', 'Stage de perfectionnement', 'Journée technique animée par les entraîneurs, tous niveaux.', [5, 4, '20:00'], 3],
    ];

    /** @return array{membres:array,seances:array,presences:array,evenements:array,inscriptions:array} (dates en minutes depuis lundi 00:00) */
    // Mentions des factures de démonstration (identiques au lieu par défaut du club et au prestataire simulé).
    private const LIEU_CLUB = 'Lyon';
    private const BANQUE = 'Banque simulée';

    public static function generer(): array
    {
        mt_srand(self::GRAINE);
        $membres = [];
        foreach (self::PERSONNES as $i => [$nom, $email, $role, $poste, $num, $assiduite, $retard]) {
            $membres[] = [
                'id' => $i + 1, 'nom' => $nom, 'email' => $email, 'role' => $role, 'poste' => $poste,
                'numero' => $role === 'membre' ? $num : null,
                'hash' => $role === 'admin' ? self::HASH_ADMIN : ($role === 'coach' ? self::HASH_COACH : self::HASH_MEMBRE),
                'assiduite' => $assiduite, 'retard' => $retard, 'cree_le' => -100 * 1440 + 9 * 60,
            ];
        }
        $joueurs = array_values(array_filter($membres, fn($m) => $m['role'] === 'membre'));

        // ---- séances
        $seances = [];
        $matchs = [-12 => 0, -9 => 1, -7 => 2, -4 => 3, -2 => 4, 0 => 5, 5 => 0];
        $annulee = [-5, 3];                                    // [semaine, jour]
        for ($w = -13; $w <= 6; $w++) {
            if ($w === 2 || $w === 3) {
                continue;                                       // fermeture des fêtes
            }
            $seances[] = self::seance($w, 1, '20:00', '22:00', 'technique', 'Technique : ' . self::THEMES_TECHNIQUE[(($w + 13) % count(self::THEMES_TECHNIQUE))], 'Gymnase Jean-Moulin', 2);
            if ($w % 2 === 0) {
                $seances[] = self::seance($w, 3, '19:30', '21:00', 'physique', 'Préparation physique', 'Gymnase Jean-Moulin', 3);
            } else {
                $seances[] = self::seance($w, 3, '20:00', '22:00', 'jeu', 'Jeu collectif : ' . self::THEMES_JEU[(($w + 13) % count(self::THEMES_JEU))], 'Gymnase Jean-Moulin', 2);
            }
            if (isset($matchs[$w])) {
                $seances[] = self::seance($w, 5, '15:00', '17:30', 'match', 'Match amical : ' . self::ADVERSAIRES[$matchs[$w]], $matchs[$w] % 2 ? 'Gymnase Marcel-Cerdan (déplacement)' : 'Salle Pierre-de-Coubertin', 2);
            }
        }
        foreach ($seances as $k => &$s) {
            $s['id'] = $k + 1;
            if ($s['semaine'] === $annulee[0] && $s['jour'] === $annulee[1]) {
                $s['statut'] = 'annulee';
                $s['titre'] = 'Jeu collectif : gymnase indisponible';
            }
        }
        unset($s);

        // ---- présences
        $presences = [];
        foreach ($seances as $s) {
            if ($s['statut'] === 'annulee') {
                continue;
            }
            $passee = $s['jour'] + 7 * $s['semaine'] < 0;
            foreach ($joueurs as $j) {
                $p = $j['assiduite'] - ($s['type'] === 'physique' ? 8 : 0) + ($s['type'] === 'match' ? 4 : 0);
                $vient = self::tirage() * 100 < $p;
                if ($passee) {
                    if ($vient) {
                        $reponse = self::choix(['present' => 85, 'peut_etre' => 8, null => 7]);
                        $reel = self::tirage() * 100 < $j['retard'] ? 'retard' : 'present';
                    } else {
                        $reponse = self::choix(['absent' => 55, null => 30, 'present' => 15]);
                        $reel = $reponse === 'absent' ? 'excuse' : 'absent';
                    }
                    $presences[] = ['membre' => $j['id'], 'seance' => $s['id'], 'reponse' => $reponse, 'reponse_le' => $s['debut'] - 1440 + mt_rand(-300, 300), 'reel' => $reel];
                } else {
                    $taux = [0 => 85, 1 => 60, 4 => 30, 5 => 15][$s['semaine']] ?? 0;
                    if (self::tirage() * 100 < $taux) {
                        $reponse = $vient ? 'present' : self::choix(['absent' => 70, 'peut_etre' => 30]);
                        $presences[] = ['membre' => $j['id'], 'seance' => $s['id'], 'reponse' => $reponse, 'reponse_le' => -mt_rand(60, 2800), 'reel' => null];
                    }
                }
            }
        }

        // ---- événements et inscriptions
        $evenements = [];
        $inscriptions = [];
        foreach (self::EVENEMENTS as $k => [$w, $d, $hd, $hf, $lieu, $titre, $desc, $lim, $nb]) {
            $id = $k + 1;
            $evenements[] = [
                'id' => $id, 'titre' => $titre, 'description' => $desc, 'lieu' => $lieu, 'statut' => 'prevu',
                'debut' => self::minutes($w, $d, $hd), 'fin' => self::minutes($w, $d, $hf),
                'limite' => self::minutes($lim[0], $lim[1], $lim[2]), 'cree_le' => self::minutes($w, $d, $hd) - 30 * 1440,
            ];
            $ordre = $joueurs;
            usort($ordre, fn($a, $b) => ($a['id'] * ($id + 7)) % 13 <=> ($b['id'] * ($id + 7)) % 13);
            foreach (array_slice($ordre, 0, $nb) as $j) {
                $inscriptions[] = ['membre' => $j['id'], 'evenement' => $id, 'inscrit_le' => self::minutes($lim[0], $lim[1] - 1, '18:00') - mt_rand(0, 4000)];
            }
        }
        // ---- boutique : produits, commandes payées (stock déjà décrémenté), paiements acceptés, factures
        $vendus = [];
        $commandes = [];
        foreach (self::COMMANDES as $k => [$membre, $jour, $lignesBrutes]) {
            $id = $k + 1;
            $lignes = [];
            $total = 0;
            foreach ($lignesBrutes as [$n, $q]) {
                [$nom, , , $prix] = self::PRODUITS[$n - 1];
                $lignes[] = ['produit' => $n, 'nom' => $nom, 'prix' => $prix, 'quantite' => $q];
                $total += $prix * $q;
                $vendus[$n] = ($vendus[$n] ?? 0) + $q;
            }
            $quand = $jour * 1440 + 18 * 60;
            $commandes[] = ['id' => $id, 'membre' => $membre, 'total' => $total, 'quand' => $quand, 'lignes' => $lignes, 'reference' => 'SIM-' . $id, 'sequence' => $k + 1, 'numero' => sprintf('F-2026-%05d', $k + 1), 'debiteur' => (string)(array_values(array_filter($membres, fn($m) => $m['id'] === $membre))[0]['nom'] ?? '')];
        }
        $produits = [];
        foreach (self::PRODUITS as $i => [$nom, $desc, $cat, $prix, $stock]) {
            $produits[] = ['id' => $i + 1, 'nom' => $nom, 'description' => $desc, 'categorie' => $cat, 'prix' => $prix, 'stock' => max(0, $stock - ($vendus[$i + 1] ?? 0)), 'cree_le' => -90 * 1440];
        }
        return compact('membres', 'seances', 'presences', 'evenements', 'inscriptions', 'produits', 'commandes');
    }

    private static function seance(int $w, int $j, string $hd, string $hf, string $type, string $titre, string $lieu, int $entraineur): array
    {
        return [
            'semaine' => $w, 'jour' => $j, 'titre' => $titre, 'type' => $type, 'lieu' => $lieu, 'entraineur' => $entraineur, 'statut' => 'prevue',
            'debut' => self::minutes($w, $j, $hd), 'fin' => self::minutes($w, $j, $hf), 'cree_le' => self::minutes($w, $j, $hd) - 14 * 1440,
        ];
    }

    public static function minutes(int $semaine, int $jour, string $heure): int
    {
        [$h, $m] = array_map('intval', explode(':', $heure));
        return $semaine * self::SEMAINE_MIN + $jour * 1440 + $h * 60 + $m;
    }

    private static function tirage(): float
    {
        return mt_rand() / mt_getrandmax();
    }

    /** Tirage pondéré : ['a' => 80, 'b' => 20]. */
    private static function choix(array $poids)
    {
        $r = mt_rand(1, array_sum($poids));
        foreach ($poids as $valeur => $p) {
            if (($r -= $p) <= 0) {
                return $valeur === '' ? null : $valeur;
            }
        }
        return null;
    }

    /** Lundi 00:00 de la semaine de $jour. */
    public static function lundi(DateTimeImmutable $jour): DateTimeImmutable
    {
        return $jour->setTime(0, 0)->modify('-' . ((int)$jour->format('N') - 1) . ' days');
    }

    // =====================================================================================================
    // Chargement dans une base (PDO : MySQL ou SQLite) - tests et aperçu
    // =====================================================================================================
    public static function charger(PDO $db, DateTimeImmutable $aujourdhui): void
    {
        $lundi = self::lundi($aujourdhui);
        $d = fn(int $min) => $lundi->modify(($min >= 0 ? '+' : '') . $min . ' minutes')->format('Y-m-d H:i:s');
        $data = self::generer();
        $db->beginTransaction();
        $ins = fn(string $sql) => $db->prepare($sql);

        $st = $ins('INSERT INTO membre (id,nom,email,mot_de_passe,role,actif,poste,numero_maillot,cree_le) VALUES (?,?,?,?,?,1,?,?,?)');
        foreach ($data['membres'] as $m) {
            $st->execute([$m['id'], $m['nom'], $m['email'], $m['hash'], $m['role'], $m['poste'], $m['numero'], $d($m['cree_le'])]);
        }
        $st = $ins('INSERT INTO seance (id,titre,debut,fin,lieu,statut,type,entraineur_id,cree_le) VALUES (?,?,?,?,?,?,?,?,?)');
        foreach ($data['seances'] as $s) {
            $st->execute([$s['id'], $s['titre'], $d($s['debut']), $d($s['fin']), $s['lieu'], $s['statut'], $s['type'], $s['entraineur'], $d($s['cree_le'])]);
        }
        $st = $ins('INSERT INTO presence (membre_id,seance_id,reponse,reponse_le,presence_reelle) VALUES (?,?,?,?,?)');
        foreach ($data['presences'] as $p) {
            $st->execute([$p['membre'], $p['seance'], $p['reponse'], $p['reponse'] === null ? null : $d($p['reponse_le']), $p['reel']]);
        }
        $st = $ins('INSERT INTO evenement (id,titre,description,debut,fin,lieu,date_limite,statut,cree_le) VALUES (?,?,?,?,?,?,?,?,?)');
        foreach ($data['evenements'] as $e) {
            $st->execute([$e['id'], $e['titre'], $e['description'], $d($e['debut']), $d($e['fin']), $e['lieu'], $d($e['limite']), $e['statut'], $d($e['cree_le'])]);
        }
        $st = $ins('INSERT INTO inscription_evenement (membre_id,evenement_id,inscrit_le) VALUES (?,?,?)');
        foreach ($data['inscriptions'] as $i) {
            $st->execute([$i['membre'], $i['evenement'], $d($i['inscrit_le'])]);
        }
        $st = $ins('INSERT INTO produit (id,nom,description,categorie,prix_centimes,stock,actif,cree_le) VALUES (?,?,?,?,?,?,1,?)');
        foreach ($data['produits'] as $p) {
            $st->execute([$p['id'], $p['nom'], $p['description'], $p['categorie'], $p['prix'], $p['stock'], $d($p['cree_le'])]);
        }
        foreach ($data['commandes'] as $c) {
            $ins('INSERT INTO commande (id,membre_id,statut,total_centimes,passee_le) VALUES (?,?,?,?,?)')->execute([$c['id'], $c['membre'], 'payee', $c['total'], $d($c['quand'])]);
            foreach ($c['lignes'] as $l) {
                $ins('INSERT INTO commande_ligne (commande_id,produit_id,nom_produit,prix_unitaire_centimes,quantite) VALUES (?,?,?,?,?)')->execute([$c['id'], $l['produit'], $l['nom'], $l['prix'], $l['quantite']]);
            }
            $ins('INSERT INTO paiement (commande_id,montant_centimes,statut,reference,tente_le) VALUES (?,?,?,?,?)')->execute([$c['id'], $c['total'], 'accepte', $c['reference'], $d($c['quand'])]);
            $ins('INSERT INTO facture (commande_id,annee,sequence,numero,total_centimes,emise_le,lieu,banque,debiteur) VALUES (?,?,?,?,?,?,?,?,?)')->execute([$c['id'], 2026, $c['sequence'], $c['numero'], $c['total'], $d($c['quand']), self::LIEU_CLUB, self::BANQUE, $c['debiteur']]);
        }
        $db->commit();
    }

    // =====================================================================================================
    // Export SQL MySQL (db/02-seed.sql) : dates relatives au lundi de la semaine où la base est créée
    // =====================================================================================================
    public static function sql(): string
    {
        $data = self::generer();
        $q = fn($v) => $v === null ? 'NULL' : "'" . str_replace(["\\", "'"], ["\\\\", "\\'"], (string)$v) . "'";
        $t = fn(int $min) => "DATE_ADD(@lundi, INTERVAL $min MINUTE)";
        $out = "-- Données de démonstration (club de volley fictif) - FICHIER GÉNÉRÉ par : php db/demo/generer-seed.php\n"
              . "-- Ne pas modifier à la main : modifier db/demo/DonneesDemo.php puis régénérer.\n"
              . "-- Comptes : admin@waylo.local / admin1234 - coach@waylo.local / coach1234 - joueur@waylo.local (et tous les joueurs) / membre1234\n"
              . "-- Les dates sont relatives au lundi de la semaine de création de la base : la démo reste d'actualité.\n"
              . "USE volley;\nSET NAMES utf8mb4;\nSET @lundi = DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY);\n\n";

        $lignes = [];
        foreach ($data['membres'] as $m) {
            $lignes[] = '(' . implode(',', [$m['id'], $q($m['nom']), $q($m['email']), $q($m['hash']), $q($m['role']), 1, $q($m['poste']), $m['numero'] ?? 'NULL', $t($m['cree_le'])]) . ')';
        }
        $out .= "INSERT INTO membre (id,nom,email,mot_de_passe,role,actif,poste,numero_maillot,cree_le) VALUES\n" . implode(",\n", $lignes) . ";\n\n";

        $lignes = [];
        foreach ($data['seances'] as $s) {
            $lignes[] = '(' . implode(',', [$s['id'], $q($s['titre']), $t($s['debut']), $t($s['fin']), $q($s['lieu']), $q($s['statut']), $q($s['type']), $s['entraineur'], $t($s['cree_le'])]) . ')';
        }
        $out .= "INSERT INTO seance (id,titre,debut,fin,lieu,statut,type,entraineur_id,cree_le) VALUES\n" . implode(",\n", $lignes) . ";\n\n";

        $lignes = [];
        foreach ($data['presences'] as $p) {
            $lignes[] = '(' . implode(',', [$p['membre'], $p['seance'], $q($p['reponse']), $p['reponse'] === null ? 'NULL' : $t($p['reponse_le']), $q($p['reel'])]) . ')';
        }
        $out .= "INSERT INTO presence (membre_id,seance_id,reponse,reponse_le,presence_reelle) VALUES\n" . implode(",\n", $lignes) . ";\n\n";

        $lignes = [];
        foreach ($data['evenements'] as $e) {
            $lignes[] = '(' . implode(',', [$e['id'], $q($e['titre']), $q($e['description']), $t($e['debut']), $t($e['fin']), $q($e['lieu']), $t($e['limite']), $q($e['statut']), $t($e['cree_le'])]) . ')';
        }
        $out .= "INSERT INTO evenement (id,titre,description,debut,fin,lieu,date_limite,statut,cree_le) VALUES\n" . implode(",\n", $lignes) . ";\n\n";

        $lignes = [];
        foreach ($data['inscriptions'] as $i) {
            $lignes[] = '(' . implode(',', [$i['membre'], $i['evenement'], $t($i['inscrit_le'])]) . ')';
        }
        $out .= "INSERT INTO inscription_evenement (membre_id,evenement_id,inscrit_le) VALUES\n" . implode(",\n", $lignes) . ";\n\n";

        $lignes = [];
        foreach ($data['produits'] as $p) {
            $lignes[] = '(' . implode(',', [$p['id'], $q($p['nom']), $q($p['description']), $q($p['categorie']), $p['prix'], $p['stock'], 1, $t($p['cree_le'])]) . ')';
        }
        $out .= "INSERT INTO produit (id,nom,description,categorie,prix_centimes,stock,actif,cree_le) VALUES\n" . implode(",\n", $lignes) . ";\n\n";

        $cmd = $cl = $pay = $fac = [];
        foreach ($data['commandes'] as $c) {
            $cmd[] = '(' . implode(',', [$c['id'], $c['membre'], "'payee'", $c['total'], $t($c['quand'])]) . ')';
            foreach ($c['lignes'] as $l) {
                $cl[] = '(' . implode(',', [$c['id'], $l['produit'], $q($l['nom']), $l['prix'], $l['quantite']]) . ')';
            }
            $pay[] = '(' . implode(',', [$c['id'], $c['total'], "'accepte'", $q($c['reference']), $t($c['quand'])]) . ')';
            $fac[] = '(' . implode(',', [$c['id'], 2026, $c['sequence'], $q($c['numero']), $c['total'], $t($c['quand']), $q(self::LIEU_CLUB), $q(self::BANQUE), $q($c['debiteur'])]) . ')';
        }
        return $out . "INSERT INTO commande (id,membre_id,statut,total_centimes,passee_le) VALUES\n" . implode(",\n", $cmd) . ";\n\n"
            . "INSERT INTO commande_ligne (commande_id,produit_id,nom_produit,prix_unitaire_centimes,quantite) VALUES\n" . implode(",\n", $cl) . ";\n\n"
            . "INSERT INTO paiement (commande_id,montant_centimes,statut,reference,tente_le) VALUES\n" . implode(",\n", $pay) . ";\n\n"
            . "INSERT INTO facture (commande_id,annee,sequence,numero,total_centimes,emise_le,lieu,banque,debiteur) VALUES\n" . implode(",\n", $fac) . ";\n";
    }
}
