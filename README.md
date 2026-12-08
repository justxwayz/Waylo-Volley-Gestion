# Waylo Volley Gestion

Application web de gestion d'un club de volley : calendrier, séances (ponctuelles ou récurrentes), événements,
présences, membres. **Monolithe PHP 8.3 + MySQL 8.4**, organisé en **vertical slices** : un dossier = une fonctionnalité.

## Lancer en local

```bash
docker compose up -d --build     # 1er démarrage : ~1 min (build + import du schéma et des données de démo)
# puis ouvrir http://localhost:8080
docker compose down              # arrêt (données conservées)
docker compose down -v           # arrêt + suppression de la base (réimport au prochain up)
```

Tout est local : les ports sont liés à `127.0.0.1`, rien n'est exposé sur le réseau.

**Base déjà existante ?** Appliquez dans l'ordre les scripts de `db/migrations/` (limitation des tentatives, rôle coach, événements,
postes / types de séance / présence à 4 statuts). Les données de démonstration ne sont importées **que sur une base neuve**
(`docker compose down -v` puis `up`) : elles ne remplacent jamais une base qui contient déjà vos données.

### Comptes et données de démonstration (`db/02-seed.sql`, à ne pas utiliser en vrai usage)

Un club fictif complet : 14 joueurs (passeurs, réceptionneurs-attaquants, centraux, pointus, libéros) avec numéro de maillot,
1 admin, 2 coachs, 43 séances (entraînements techniques, préparation physique, jeu collectif, matchs) autour de la date de création
de la base, avec présences pointées (présent / en retard / absent / excusé) et réponses annoncées, plus 7 événements avec inscriptions.
Les dates sont **relatives à la semaine de création** : la démo reste d'actualité.

| Rôle | Email | Mot de passe |
|---|---|---|
| Admin | `admin@waylo.local` | `admin1234` |
| Coach | `coach@waylo.local` (et `nadia.benali@waylo.local`) | `coach1234` |
| Joueur | `joueur@waylo.local` (Léa Fontaine, passeuse) et tous les autres joueurs | `membre1234` |

La source unique des données est `db/demo/DonneesDemo.php` ; après modification : `php db/demo/generer-seed.php` régénère `db/02-seed.sql`
(un test vérifie que les deux sont synchronisés).

### Aperçu sans Docker (développement)

```bash
php tests/apercu/preparer.php                                 # base SQLite jetable remplie avec les données de démo
php -S 127.0.0.1:8099 -t public tests/apercu/routeur.php      # http://127.0.0.1:8099
```

`WAYLO_NOW="2026-12-07 09:30:00"` fige l'heure (captures reproductibles).

## Interface

Identité de club sportif : marine + azur (un seul bleu), titres en italique gras majuscules, chiffres façon tableau d'affichage,
maillots numérotés, lignes de terrain en filigrane. Menu latéral groupé (Club / Mon espace / Gestion) qui devient un tiroir sur mobile.
Les statuts se lisent par une icône **et** une teinte (jamais la couleur seule). CSS unique : `public/style.css` ; JS minimal et facultatif : `public/app.js`
(fiche rapide du calendrier, confirmations). Composants réutilisables : `Shared/Ui.php` (boutons, cartes, stats, badges, maillots) et `Shared/Icones.php` (icônes SVG).

**Cohérence des chiffres** : tout est calculé dans `Shared/Statistiques.php` (une séance créée apparaît au calendrier, dans la liste des séances et dans les compteurs
sans autre étape). Taux de présence = (présents + retards) / (présents + retards + absents) ; les excusés ne comptent ni pour ni contre ; seules les séances
non annulées, commencées et pointées sont comptées.

## Tests (sans Docker ni MySQL)

```bash
php tests/run.php
```

Chaque slice a son test dans son dossier (`Modules/<Module>/<Slice>/<Slice>Test.php`), exécuté sur une base SQLite en mémoire.
`tests/` contient en plus les tests du noyau (session, rôles, menu, cache des routes, CSV, erreurs) et un test d'ensemble.

## Rôles

Hiérarchie : **membre < coach < admin** (un rôle supérieur hérite des droits des rôles inférieurs).

| Rôle | Peut |
|---|---|
| Membre | Voir le calendrier, répondre aux séances, s'inscrire aux événements, voir ses présences, modifier son profil |
| Coach | + voir les participants, pointer les présences, voir les inscrits aux événements, exporter les présences |
| Admin | + gérer séances, événements et membres, réinitialiser un mot de passe, exporter les membres |

## Fonctionnalités (slices)

| Slice | Rôle | Ce qu'elle fait | Règle métier |
|---|---|---|---|
| `Connexion` / `Deconnexion` | tous | Session, mot de passe haché | Limitation des tentatives (voir ci-dessous) ; compte désactivé refusé ; identifiant de session régénéré |
| `ModifierMonProfil` | membre | Nom, mot de passe | Ancien mot de passe exigé, 8 caractères min. |
| `VoirTableauDeBord` | membre | Joueurs, séances à venir, taux global, prochaine séance, dernières séances, événements | Chiffres de `Shared/Statistiques` |
| `VoirCalendrier` | membre | Grille complète du mois (jours voisins, aujourd'hui, mois/année, fiche rapide) ; liste sur mobile | Indicateurs par type ; annulé barré |
| `ListerSeances` | membre | Toutes les séances, filtres à venir/passées et type, pagination | - |
| `VoirEffectif` / `VoirFicheJoueur` | membre | Cartes de maillot par poste ; fiche joueur et historique | E-mail visible des coachs seulement |
| `VoirDetailSeance` | membre | Fiche séance + boutons de réponse | Actions selon le rôle |
| `RepondrePresence` | membre | Présent / peut-être / absent | Modifiable jusqu'à 2 h avant, pas sur séance annulée |
| `VoirMesPresences` | membre | Historique + taux de présence | Voir « Cohérence des chiffres » |
| `CreerSeance` / `ModifierSeance` / `AnnulerSeance` | admin | Gestion des séances (type, entraîneur) | Fin après début ; pas de modif/annulation d'une séance commencée ; annuler = marquer, jamais supprimer |
| `CreerSeanceRecurrente` | admin | Génère une saison (ex. chaque mardi et jeudi) | 120 séances max, pas de doublon, période non passée |
| `VoirListeParticipants` | coach | Qui a répondu quoi, qui n'a pas répondu | Seuls les membres actifs comptent |
| `PointerPresenceReelle` | coach | Le jour J : présent / en retard / absent / excusé, « Tous présents » | Séance commencée et non annulée ; non mentionné = absent |
| `ListerEvenements` / `VoirDetailEvenement` | membre | Événements à venir/passés, fiche | - |
| `InscrireEvenement` | membre | S'inscrire / se désinscrire | Avant la date limite, pas en double, pas si annulé |
| `CreerEvenement` / `AnnulerEvenement` | admin | Tournoi, match, soirée | Date limite au plus tard au début ; annuler = marquer |
| `ExporterPresences` / `ExporterInscritsEvenement` | coach | Export CSV (séance, mois ou historique ; inscrits) | Séparateur `;`, BOM UTF-8, anti-injection de formules |
| `ExporterMembres` | admin | Export CSV des membres | Jamais de mot de passe |
| `ListerMembres` | admin | Liste paginée (20 par page) + recherche | - |
| `AjouterMembre` | admin | Création avec mot de passe temporaire, poste et numéro | Email unique ; rôle membre, coach ou admin |
| `DesactiverMembre` | admin | Désactiver / réactiver | Jamais de suppression ; pas soi-même ; toujours un admin actif |
| `ReinitialiserMotDePasse` | admin | Nouveau mot de passe temporaire | Débloque aussi un compte bloqué |

### Limitation des tentatives de connexion

Par adresse email (même inconnue, pour ne rien révéler) : 5 échecs = un blocage. Avertissement dès le 3e échec
(« il vous reste 2 tentatives avant blocage »), puis **palier 1 : 1 minute**, **palier 2 : 5 minutes**,
**palier 3 : « Trop de tentatives, contactez un admin. »** Seule une réinitialisation de mot de passe par un admin débloque.
Une connexion réussie remet tout à zéro.

## Architecture : monolithe modulaire + vertical slices

Un seul déploiement et une seule base, mais le code est rangé en **modules métier** ; chaque module contient des **slices** (une fonctionnalité = un dossier).

```
public/index.php          front controller (aucune logique métier ; toute erreur => page lisible)
Shared/                   noyau TECHNIQUE : Database, Session, Context, Router (+ cache), Menu, Layout, Html, Ui, Response,
                          Roles, Regles, Csv, Prix, SeanceDonnees, SeanceFormulaire, Erreurs, PageErreur
Modules/
  Identite/  Planning/  Presences/  Evenements/  Pilotage/        (le club : 29 slices)
  Catalogue/  Commande/  Paiement/  Facturation/                  (la boutique : 8 slices)
    Api/<Module>Api.php   interface publique : la seule chose que les autres modules peuvent utiliser
    <Slice>/
      <Nom>Handler.php    règles métier + SQL (testable, reçoit le PDO et l'heure)
      <Nom>View.php       HTML de la slice
      Route.php           URL, rôle requis, entrée de menu (facultative) et contrôleur
      <Nom>Test.php       tests de la slice
db/                       schéma, données de démo, migrations
docker/, docker-compose.yml
tests/                    lanceur, tests du noyau, ArchitectureTest (frontières entre modules)
```

Règles vérifiées par `tests/ArchitectureTest.php` : un module ne connaît d'un autre que son `Api/` ; `Shared/` ne dépend d'aucun module ; chaque module de la boutique ne lit et n'écrit que ses propres tables.

## Boutique du club (merch)

Accessible à tous les membres depuis le menu « Boutique » : maillots, vêtements, équipement, goodies.

| Module | Slice | Rôle | Règle métier |
|---|---|---|---|
| Catalogue | `ListerProduits` | membre | Vitrine filtrable par catégorie ; les produits retirés ne sont pas listés ; rupture et stock faible signalés |
| Catalogue | `CreerProduit` | admin | Nom obligatoire, prix > 0 saisi en euros, stocké en centimes, stock entier ≥ 0 |
| Commande | `AjouterAuPanier` | membre | Quantité de 1 à 10, jamais au-delà du stock (panier compris) |
| Commande | `VoirPanier` / `RetirerDuPanier` | membre | Prix actuels du catalogue ; paiement bloqué si une quantité dépasse le stock |
| Commande | `VoirMesCommandes` | membre | Prix et totaux figés dans la commande |
| Paiement | `PayerPanier` | membre | Paiement **simulé** (aucune donnée bancaire) ; refus au-dessus de 500 € pour démontrer l'échec ; transaction unique : stock, commande, paiement, facture |
| Facturation | `GenererFacture` | membre | Une facture par commande payée, générée automatiquement : numéro `F-<année>-<séquence continue>`, date, lieu, banque débitée, débiteur, mention de TVA, tampon du club ; visible par son propriétaire et les admins |

Comptes de démonstration : `joueur@waylo.local` / `membre1234` (6 commandes de démo dont une facture par commande payée).

## Analyses d'architecture (TP1, TP2, TP3)

- [TP1 - Analyse de l'architecture](docs/TP1-analyse-architecture.md) : monolithe modulaire, avantages/inconvénients, coût d'un durcissement ou d'une extraction en service.
- [TP2 - Vertical slices](docs/TP2-analyse-vertical-slice.md) : avantages/inconvénients, usage avec l'IA générative, cas de la boutique.
- [Dossier de conception](docs/dossier-de-conception.md) : sommaire du BC01, architecture, infrastructure, matrice exigences. Détails : [veille](docs/veille.md), [besoins](docs/besoins.md), [faisabilité](docs/faisabilite.md), [technologies, performance et sécurité](docs/choix-technologiques.md), [données](docs/donnees.md), [flux](docs/flux.md), [plan de test](docs/plan-de-test.md).
- Outils : `php tools/benchmark.php [facteur]` (temps de réponse des pages), `php tests/run.php` (tests).
- [Contextes métier et langage](docs/contextes.md) et [ébauche des slides de l'oral](docs/slides/README.md).
- Agents d'analyse : `.claude/agents/architecture-analyst.md` et `.claude/agents/vertical-slice-analyst.md`.

## Workflow Git

Une branche par fonctionnalité (`feat/...`, `fix/...`, `refactor/...`, `perf/...`, `docs/...`), des commits atomiques,
fusion dans `main` avec `--no-ff` pour garder l'historique des slices lisible (`git log --graph --oneline`).

## Pistes d'évolution

Capacité maximale et liste d'attente, rappels par email, statistiques de présence, plusieurs équipes.
