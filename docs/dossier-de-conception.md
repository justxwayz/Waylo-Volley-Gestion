# Dossier de conception — Waylo Volley

> Document unique qui rassemble la mise en situation, de la veille jusqu'aux tests. Chaque partie renvoie au document détaillé. Version du 8 décembre 2026.

## Sommaire et correspondance avec les compétences

| Partie | Contenu | Compétence | Document détaillé |
|---|---|---|---|
| 1 | Contexte et objectifs | C2 | `docs/slides/contexte.md` |
| 2 | Veille technologique, normative, législative | C1 | `docs/veille.md` |
| 3 | Besoins : interviews, enquête, traçabilité | C2 | `docs/besoins.md`, `docs/slides/impact-mapping.md`, `docs/slides/priorisation.md` |
| 4 | Faisabilité : ressources, scores, risques | C3 | `docs/faisabilite.md` |
| 5 | Architecture logicielle | C4 | `docs/TP1-analyse-architecture.md`, `docs/TP2-analyse-vertical-slice.md`, `docs/contextes.md`, §7 ci-dessous |
| 6 | Choix des technologies, performance, sécurité | C5 | `docs/choix-technologiques.md`, `tools/benchmark.php` |
| 7 | Modélisation des données | C7 | `docs/donnees.md` |
| 8 | Modélisation des flux | C8 | `docs/flux.md` |
| 9 | Conception des tests | C9 | `docs/plan-de-test.md` |
| 10 | Présentation orale | C6 | `docs/presentation-client.md` |

## 1. Contexte et objectifs
Waylo Volley est un club de volley amateur. Les présences sont recueillies par messages de groupe et tableur : personne ne sait fiablement qui vient ni le taux de présence. La v1 apporte une application web locale : planning, réponses, pointage, événements, tableau de bord, et une **boutique** de merchandising (maillots, vêtements, équipement, goodies) avec panier, paiement simulé et facture.

Objectifs mesurables : un seul endroit pour répondre et pointer ; un taux de présence unique ; un achat complet en moins de 2 minutes ; zéro vente au-delà du stock ; pages en moins de 0,5 s.

## 2 à 4. Veille, besoins, faisabilité
Résumés des décisions : monolithe modulaire (veille S4, S6) ; 16 besoins sur 18 traités en v1, soit 89 % (`docs/besoins.md`) ; faisabilité **haute** pour la v1 locale, **moyenne** pour une mise en production (`docs/faisabilite.md`).

## 5. Architecture (C4)

### 5.1 Contexte et conteneurs (modèle C4, niveaux 1 et 2)

```mermaid
flowchart TB
  subgraph Utilisateurs
    J[Joueur]; C[Coach]; A[Administrateur]
  end
  subgraph Poste local - Docker Compose
    WEB["Conteneur web<br/>PHP 8.3 + Apache<br/>application Waylo (monolithe modulaire)"]
    DB[("Conteneur MySQL 8.4<br/>base volley")]
  end
  PS["Prestataire de paiement<br/>(simulé, interface remplaçable)"]
  J & C & A -- "navigateur, HTTP local 127.0.0.1:8080" --> WEB
  WEB -- "SQL, requêtes préparées" --> DB
  WEB -. "interface PrestatairePaiement" .-> PS
```

### 5.2 Composants (niveau 3) : 9 modules, 4 interfaces publiques

```mermaid
flowchart LR
  subgraph Club
    ID[Identité]; PL[Planning]; PR[Présences]; EV[Événements]; PI[Pilotage]
  end
  subgraph Boutique
    CAT[Catalogue]; COM[Commande]; PAY[Paiement]; FAC[Facturation]
  end
  SH[(Shared : routeur, session, HTML, prix, statistiques)]
  PAY -- CommandeApi --> COM
  PAY -- CatalogueApi --> CAT
  PAY -- FacturationApi --> FAC
  COM -- CatalogueApi --> CAT
  FAC -- CommandeApi --> COM
  FAC -- MembreApi --> ID
```

Règles : un module ne connaît d'un autre que son `Api/` ; `Shared` ne dépend d'aucun module ; chaque slice a une route et un test (`tests/ArchitectureTest.php`).

### 5.3 Infrastructure et déploiement

| Élément | Choix | Raison |
|---|---|---|
| Orchestration | Docker Compose, 2 services (web, base) | Lancement en une commande, reproductible |
| Réseau | Ports liés à 127.0.0.1 uniquement | Rien d'exposé hors du poste (exigence « 100 % local ») |
| Données | Volume MySQL persistant ; seed de démonstration au premier démarrage | Reprise des données entre redémarrages |
| Sauvegarde | Export SQL manuel (`mysqldump`) | Automatisation écartée en v1 |
| Configuration | Variables d'environnement (`CLUB_LIEU`, accès base) ; erreur explicite si absente | Pas de secret dans le code |
| Évolution | Extraction possible de la boutique en service (interface `Api/` déjà isolée) | Scénario décrit au §5.5 |

### 5.4 Matrice exigence → composant

| Exigence | Type | Composant porteur | Vérification |
|---|---|---|---|
| Savoir qui vient, pointer, répondre | Fonctionnelle | Modules Présences, Planning | Tests de slices |
| Acheter, payer, facturer | Fonctionnelle | Modules Catalogue, Commande, Paiement, Facturation | `PayerPanierTest`, `GenererFactureTest` |
| Intégrité du paiement | Non fonctionnelle (fiabilité) | `PayerPanierHandler` : transaction unique | Tests d'atomicité |
| Sécurité de connexion | Non fonctionnelle (sécurité) | Module Identité (`Connexion`), `Shared/Session` | Tests de blocage, CSRF |
| Rapidité (moins de 0,5 s) | Non fonctionnelle (performance) | Cache de routes (`Shared/Router`), pagination | `tools/benchmark.php` : 51 ms au plus |
| Cohérence des chiffres | Non fonctionnelle (exactitude) | `Shared/Statistiques` | `VoirTableauDeBordTest`, `DonneesDemoTest` |
| Maintenabilité | Non fonctionnelle | Modules, slices, test d'architecture | `ArchitectureTest` |
| Conformité facture | Légale | Module Facturation | `GenererFactureTest`, `docs/veille.md` D11 |
| Lancement local | Infrastructure | Docker Compose | Recette manuelle |

Qualités nommées selon la norme ISO/IEC 25010 : adéquation fonctionnelle, performance, sécurité, fiabilité, maintenabilité.

### 5.5 Scénario d'évolution : extraire la boutique
1. Le module Boutique ne dépend du club que par `MembreApi::nom()`.
2. On expose les quatre `Api/` de la boutique par HTTP et on remplace l'appel direct par un client.
3. La base de la boutique (6 tables) est déplacée dans son propre schéma : aucune clé étrangère vers les tables du club, hors `membre_id`.
4. Coût estimé : 3 à 5 jours (TP1, option C), sans toucher au code des 5 modules du club.

## 6 à 9. Technologies, données, flux, tests
Voir les documents détaillés : `docs/choix-technologiques.md` (grille scorée, performance, sécurité), `docs/donnees.md` (MCD, MLD, dictionnaire), `docs/flux.md` (flux de données et séquences), `docs/plan-de-test.md` (stratégie, matrice, cas de test, critères d'acceptation).

## 10. Présentation orale
Présentation de 13 slides pour un client non technique : voir `docs/presentation-client.md` (plan, messages et notes).
