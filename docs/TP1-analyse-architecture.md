# TP1 - Analyse de l'architecture de Waylo Volley Gestion

Projet analysé : ce dépôt (application de club de volley + boutique, PHP 8.3 + MySQL 8.4 + Docker).
Méthode : agent `architecture-analyst` (`.claude/agents/architecture-analyst.md`). « Mesuré » = relevé dans le code ; « estimé » = hypothèse.

## Sommaire
1. Verdict en une page
2. Mesures
3. Architecture actuelle : monolithe modulaire
4. Avantages et inconvénients
5. Changer d'architecture : coût et gain
6. Projections
7. Recommandation

## 1. Verdict en une page

| Question | Réponse |
|---|---|
| Architecture actuelle | **Monolithe modulaire** : 1 déploiement, 1 base, **9 modules métier**, **37 vertical slices** à l'intérieur. |
| Historique | v1 : monolithe en 29 slices sans module ; v2 : rangement en 5 modules ; v3 : ajout de la boutique en 4 modules (Catalogue, Commande, Paiement, Facturation). |
| Micro-services ? | Non : rien dans le besoin ne le justifie. |
| Frontières imposées ? | Oui, par test : un module ne connaît d'un autre que son dossier `Api/`, et la boutique ne touche que ses propres tables. |
| Limite actuelle | Les 5 modules du club (Identité, Planning, Présences, Événements, Pilotage) lisent encore des tables communes ; seuls les 4 modules boutique et `MembreApi` respectent la propriété stricte des données. |

## 2. Mesures

| Mesure | Valeur |
|---|---|
| Modules / slices | 9 / 37 |
| Interfaces publiques (`Modules/*/Api`) | 4 : `MembreApi`, `CatalogueApi`, `CommandeApi`, `FacturationApi` |
| Code des modules, hors tests | 3 137 lignes |
| Noyau technique `Shared/` | 23 fichiers, 1 159 lignes |
| Tests | 528 vérifications, 47 fichiers de test |
| Tables | 12 (6 club + 6 boutique) |
| Dépendances de classes entre modules hors `Api/` | **0** (test `tests/ArchitectureTest.php`) |
| Dépendances `Shared` → modules | **0** |
| Déploiements | 1 conteneur PHP + 1 base MySQL |

## 3. Architecture actuelle

```mermaid
flowchart TB
  nav[Navigateur] --> idx["public/index.php"]
  idx --> router["Shared/Router<br/>découvre Modules/*/*/Route.php"]
  subgraph Club
    Identite["Identité<br/>8 slices"]
    Planning["Planning<br/>7 slices"]
    Presences["Présences<br/>5 slices"]
    Evenements["Événements<br/>6 slices"]
    Pilotage["Pilotage<br/>3 slices"]
  end
  subgraph Boutique
    Catalogue["Catalogue<br/>2 slices"]
    Commande["Commande<br/>4 slices"]
    Paiement["Paiement<br/>1 slice"]
    Facturation["Facturation<br/>1 slice"]
  end
  router --> Club & Boutique
  Paiement -- CommandeApi --> Commande
  Paiement -- CatalogueApi --> Catalogue
  Paiement -- FacturationApi --> Facturation
  Commande -- CatalogueApi --> Catalogue
  Facturation -- CommandeApi --> Commande
  Facturation -- MembreApi --> Identite
  Club & Boutique --> shared["Shared/ (technique)"]
  shared --> db[("MySQL, 12 tables")]
```

Arborescence :

```text
Modules/
  Catalogue/   Api/CatalogueApi.php   CreerProduit/  ListerProduits/
  Commande/    Api/CommandeApi.php    AjouterAuPanier/  VoirPanier/  RetirerDuPanier/  VoirMesCommandes/
  Paiement/    PayerPanier/ (Handler, PrestatairePaiement, PrestataireSimule, Route, Test)
  Facturation/ Api/FacturationApi.php GenererFacture/
  Identite/    Api/MembreApi.php      Connexion/ AjouterMembre/ ... (8)
  Planning/ Presences/ Evenements/ Pilotage/
Shared/        Router, Layout, Ui, Html, Session, Csv, Prix, Roles, Regles, Statistiques...
```

**Classement.** C'est un monolithe modulaire : modules orientés métier, vertical slices à l'intérieur, communication entre modules par interfaces publiques. Les règles sont vérifiées par un test d'architecture, pas seulement par convention.

## 4. Avantages et inconvénients

| Avantages (preuve) | Inconvénients (preuve) |
|---|---|
| Un seul déploiement, `docker compose up` suffit | Une base partagée : un module pourrait contourner son `Api` (les 5 modules du club le font pour les jointures) |
| Frontières testées : 0 dépendance interdite entre modules | Les `Api` sont des classes concrètes, pas des interfaces PHP : on ne peut pas les substituer facilement |
| Une transaction unique pour payer : stock, commande, paiement et facture sont atomiques (`PayerPanier`) | Un module qui monte en charge ne peut pas être déployé seul |
| La boutique a été ajoutée sans modifier les 29 slices existantes (sauf menu) | `Shared/` mêle encore des règles métier du club (`Regles`, `Statistiques`) |
| Prestataire de paiement derrière une interface : remplaçable sans toucher la slice | La lecture d'une séance est dupliquée dans 7 des 10 handlers qui lisent `seance` |
| 528 tests sans MySQL ni Docker (SQLite en mémoire) | Un changement de schéma touche plusieurs modules du club (statuts de présence : 9 fichiers) |

## 5. Changer d'architecture : coût et gain (estimé)

| Direction | Complexité | Évolutivité | Coût | Risque principal | Justifiée si... |
|---|---|---|---|---|---|
| A. Revenir à une architecture en couches | plus faible | plus faible | 3 à 4 jours | perte des frontières testées | une équipe ne connaît que ce modèle |
| **B. Rester en monolithe modulaire et durcir les frontières** (interfaces PHP, tables du club par module) | égale | élevée | **1 à 2 jours** | refaire les jointures du club | on veut finir le travail commencé |
| C. Micro-services : Boutique séparée du Club | élevée | très élevée | 3 à 5 semaines | cohérence stock / commande / paiement entre services, supervision | la boutique doit monter en charge ou avoir sa propre équipe |

Coût d'un pas de plus (B → C) pour la seule boutique : bases séparées, API HTTP entre Commande, Paiement, Catalogue et Facturation, gestion des pannes partielles (paiement accepté mais stock non débité), authentification partagée. Le paiement, aujourd'hui une transaction SQL, deviendrait une saga.

## 6. Projections

### 6.1 Durcir les frontières (direction B)

```php
// Aujourd'hui : classe concrète
final class CatalogueApi { public function produit(int $id): ?array {...} }

// Cible : interface + implémentation, injectées
interface CatalogueApi { public function produit(int $id): ?array; public function retirerStock(int $id, int $q): bool; }
final class CatalogueSql implements CatalogueApi { public function __construct(private PDO $db) {} ... }
```

### 6.2 Extraction de la boutique en service (direction C)

```mermaid
flowchart LR
  web["Site du club (PHP)"] -- HTTP --> boutique["Service Boutique<br/>Catalogue + Commande + Paiement + Facturation<br/>base propre"]
  web --> club["Club<br/>Identité, Planning, Présences, Événements"]
  boutique -- "MembreApi (HTTP)" --> club
```

On extrairait **la boutique entière** (4 modules déjà isolés, 6 tables à elle) plutôt qu'un module à la fois : c'est le seul découpage qui garde la transaction de paiement locale. Le seul lien sortant est `MembreApi::nom()`.

### 6.3 Plan de migration vers B (estimé : 1 à 2 jours)

| Étape | Durée |
|---|---|
| Transformer les 4 `Api` en interfaces + implémentations | 0,25 j |
| Créer `PlanningApi`, `PresenceApi` et remplacer les lectures croisées des modules du club | 1 j |
| Étendre le test de propriété des tables aux 5 modules du club | 0,25 j |
| Documenter dans `docs/contextes.md` | 0,25 j |

## 7. Recommandation

1. **Garder le monolithe modulaire** : il couvre le besoin, se déploie simplement et ses frontières sont testées.
2. **Terminer le durcissement** (direction B) avant tout ajout important aux modules du club.
3. **Extraire la boutique en service** seulement si elle doit monter en charge ou avoir sa propre équipe ; le découpage est déjà prêt.
4. **Écarter** le retour aux couches et les micro-services fins.
