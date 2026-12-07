# TP1 - Analyse de l'architecture de Waylo Volley Gestion

Projet analysé : ce dépôt (application de gestion d'un club de volley, PHP 8.3 + MySQL 8.4 + Docker).
Méthode : agent `architecture-analyst` (`.claude/agents/architecture-analyst.md`). Les chiffres marqués « mesuré » viennent du code ; les chiffres marqués « estimé » sont des hypothèses.

## Sommaire
1. Verdict en une page
2. Mesures
3. Architecture actuelle
4. Avantages et inconvénients de l'architecture actuelle
5. Changer d'architecture : trois directions, coût et gain
6. Projections (schémas, code, dossiers)
7. Recommandation

---

## 1. Verdict en une page

| Question | Réponse |
|---|---|
| Architecture actuelle ? | **Monolithe** (un seul déploiement PHP, une seule base MySQL) **organisé en vertical slices** : un dossier par fonctionnalité. |
| Monolithe modulaire ? | **Pas encore.** Il y a des frontières entre fonctionnalités (aucune ne dépend d'une autre) mais pas entre domaines métier : les 29 slices partagent un noyau `Shared/` et toutes les tables. |
| Micro-services ? | Non, et rien dans le besoin ne le justifie. |
| Faut-il changer ? | Pas maintenant. Si le club grandit, l'étape suivante logique est le **monolithe modulaire** (5 modules métier), pour environ 2 à 4 jours (estimé). |

## 2. Mesures

| Mesure | Valeur | Comment |
|---|---|---|
| Fonctionnalités (slices) | 29 | `ls Features` |
| Code des slices, hors tests | 2 363 lignes | `Handler`, `View`, `Route` |
| Noyau partagé | 22 fichiers, 1 140 lignes | `Shared/` |
| Tests | 396 vérifications, environ 1 030 lignes | `php tests/run.php` |
| Tables | 6 (`membre`, `seance`, `presence`, `evenement`, `inscription_evenement`, `tentative_connexion`) | `db/01-schema.sql` |
| Dépendances d'une slice vers une autre | **0** | recherche des noms de `Handler` / `View` des autres slices dans chaque slice |
| Déploiements | 1 (conteneur PHP) + 1 base | `docker-compose.yml` |
| Plus gros fichier de slice | 149 lignes (`VoirCalendrierView`) | `wc -l` |

## 3. Architecture actuelle

```mermaid
flowchart TB
  nav[Navigateur] --> idx["public/index.php<br/>(front controller)"]
  idx --> router["Shared/Router<br/>découvre Features/*/Route.php"]
  router --> s1["Slice CreerSeance"]
  router --> s2["Slice VoirCalendrier"]
  router --> s3["Slice PointerPresenceReelle"]
  router --> sn["... 26 autres slices"]
  s1 & s2 & s3 & sn --> shared["Shared/<br/>Html, Ui, Layout, Roles, Regles,<br/>Statistiques, Csv, Session..."]
  shared --> db[("MySQL<br/>6 tables")]
```

Une slice = un dossier, par exemple `Features/PointerPresenceReelle/` :

| Fichier | Rôle |
|---|---|
| `Route.php` | déclare le chemin, le rôle requis, l'entrée de menu |
| `...Handler.php` | règles métier + requêtes SQL |
| `...View.php` | HTML |
| `...Test.php` | tests sur une base SQLite en mémoire |

**Classement.** C'est un monolithe, car tout est déployé ensemble avec une seule base. Il n'est pas « en couches » (pas de dossiers `Controllers/`, `Models/`, `Views/`) mais découpé par fonctionnalité. Il n'est pas un monolithe modulaire au sens strict, car :
- il n'y a pas de **modules métier** avec une interface publique : `Statistiques` lit `presence`, `seance` et `membre` directement ;
- n'importe quelle slice peut lire n'importe quelle table ;
- le noyau `Shared/` mélange des outils techniques (`Router`, `Session`, `Csv`) et des règles métier (`Regles`, `Statistiques`, `Postes`).

## 4. Avantages et inconvénients de l'architecture actuelle

### Avantages (avec preuves)

| Avantage | Preuve dans le projet |
|---|---|
| Très simple à déployer et à faire tourner | `docker compose up`, 2 conteneurs, aucune file de messages, aucun service externe |
| Ajouter une fonctionnalité = ajouter un dossier | `ListerSeances`, `VoirEffectif` et `VoirFicheJoueur` ont été ajoutés sans modifier une autre slice (le `Router` les découvre) |
| Faible couplage entre fonctionnalités | 0 dépendance d'une slice vers une autre (mesuré) |
| Testable sans infrastructure | 396 vérifications sur SQLite en mémoire, sans Docker ni MySQL |
| Cohérence des données facile | une seule base, des transactions simples ; les chiffres du tableau de bord et de « Mes présences » viennent de `Shared/Statistiques` |
| Performances correctes sans effort | un appel de fonction, pas de réseau entre fonctionnalités ; le cache des routes évite de charger tous les `Route.php` |

### Inconvénients (avec preuves)

| Inconvénient | Preuve dans le projet |
|---|---|
| Un changement de schéma touche beaucoup de slices | remplacer `presence.venu` (oui/non) par `presence_reelle` (4 statuts) a fait toucher 9 fichiers (slices et noyau) qui référencent aujourd'hui `presence_reelle` (mesuré), plus la migration `db/migrations` |
| Requêtes dupliquées | la lecture d'une séance par identifiant est réécrite dans 7 des 10 handlers qui lisent `seance` |
| `Shared/` peut devenir un fourre-tout | 22 fichiers, 1 140 lignes, dont des règles métier (`Regles`, `Statistiques`, `Postes`, `TypesSeance`) |
| Pas de frontière de domaine | rien n'empêche une slice « Événements » de lire la table `presence` |
| Une seule base et un seul déploiement | impossible de faire monter en charge une partie seule (le calendrier, par exemple) |
| Un seul langage, une seule équipe | non bloquant aujourd'hui ; deviendrait un frein avec plusieurs équipes |

## 5. Changer d'architecture : trois directions

Les coûts sont **estimés** (une personne, projet connu, tests existants).

| Direction | Complexité | Évolutivité | Coût estimé | Risque principal | Justifié si... |
|---|---|---|---|---|---|
| **A. Plus simple** : revenir à une architecture en couches (contrôleurs, modèles) | plus faible | plus faible | 2 à 3 jours | recréer le couplage et les fichiers fourre-tout ; perte de la testabilité par slice | on voulait un framework classique pour une équipe qui le connaît |
| **B. Monolithe modulaire** : 5 modules métier, interface publique par module, vertical slices à l'intérieur | moyenne | élevée | **2 à 4 jours** | découper les modules au mauvais endroit | plusieurs équipes, ou règles métier qui se complexifient |
| **C. Micro-services** : 1 service par module, bases séparées, appels HTTP | élevée | très élevée | 4 à 6 semaines | cohérence entre services (une présence dépend d'un membre et d'une séance), supervision, déploiements | un module doit monter en charge seul, ou des équipes autonomes |

**Ce que coûte chaque pas**
- A → perte : tests par slice, absence de couplage. Gain : familiarité d'un modèle classique.
- B → coût surtout de **découpage** (qui possède quelle table) et d'**interfaces** (ce qu'un module expose aux autres). Pas d'infrastructure en plus.
- C → B plus : bases séparées, API entre services, gestion des pannes partielles, jointures impossibles (le tableau de bord devrait appeler 3 services), authentification partagée.

## 6. Projections

### 6.1 Découpage en modules métier (direction B)

| Module (contexte) | Slices | Tables possédées |
|---|---|---|
| **Identite** | Connexion, Deconnexion, ModifierMonProfil, AjouterMembre, DesactiverMembre, ListerMembres, ReinitialiserMotDePasse, ExporterMembres (8) | `membre`, `tentative_connexion` |
| **Planning** | CreerSeance, ModifierSeance, AnnulerSeance, CreerSeanceRecurrente, ListerSeances, VoirCalendrier, VoirDetailSeance (7) | `seance` |
| **Presences** | RepondrePresence, PointerPresenceReelle, VoirListeParticipants, VoirMesPresences, ExporterPresences (5) | `presence` |
| **Evenements** | ListerEvenements, VoirDetailEvenement, CreerEvenement, AnnulerEvenement, InscrireEvenement, ExporterInscritsEvenement (6) | `evenement`, `inscription_evenement` |
| **Pilotage** | VoirTableauDeBord, VoirEffectif, VoirFicheJoueur (3) | aucune : lecture seule via les interfaces des autres modules |

```mermaid
flowchart LR
  subgraph Identite
    i[8 slices]
  end
  subgraph Planning
    p[7 slices]
  end
  subgraph Presences
    pr[5 slices]
  end
  subgraph Evenements
    e[6 slices]
  end
  subgraph Pilotage
    t[3 slices]
  end
  pr -- "SeanceApi, MembreApi" --> p
  pr -- MembreApi --> i
  e -- MembreApi --> i
  t -- "StatsApi" --> pr
  t -- "SeanceApi" --> p
  t -- "EvenementApi" --> e
```

Règle : un module ne lit **jamais** la table d'un autre ; il appelle son interface publique.

### 6.2 Arborescence cible

```text
src/
  Identite/
    Api/MembreApi.php            <- seule porte d'entrée des autres modules
    Domaine/Role.php, Poste.php
    Slices/Connexion/ ... (Route, Handler, View, Test)
    Slices/AjouterMembre/ ...
  Planning/
    Api/SeanceApi.php
    Domaine/TypeSeance.php
    Slices/CreerSeance/ ...
  Presences/
    Api/PresenceApi.php          <- taux, présences d'une séance
    Domaine/StatutPresence.php, TauxDePresence.php
    Slices/PointerPresenceReelle/ ...
  Evenements/ ...
  Pilotage/
    Slices/VoirTableauDeBord/ ...
  Shared/                        <- seulement le technique : Router, Session, Csv, Html, Ui
```

### 6.3 Exemple de frontière entre modules

Aujourd'hui (`Shared/Statistiques.php`) : le tableau de bord lit directement les tables.

```php
// Aujourd'hui : requête SQL sur presence + seance + membre depuis le tableau de bord
$stats = Statistiques::tauxClub($db, $now);
```

Cible : le module `Pilotage` appelle l'interface publique de `Presences`.

```php
// Presences/Api/PresenceApi.php - la seule chose que les autres modules voient
interface PresenceApi
{
    /** @return array{etait_la:int,absents:int,excuses:int,pointees:int,taux:?int} */
    public function tauxDuClub(DateTimeImmutable $now): array;
    public function tauxDuJoueur(int $membreId, DateTimeImmutable $now): array;
}

// Pilotage/Slices/VoirTableauDeBord/VoirTableauDeBordHandler.php
final class VoirTableauDeBordHandler
{
    public function __construct(private PresenceApi $presences, private SeanceApi $seances) {}

    public function handle(DateTimeImmutable $now): array
    {
        return ['taux' => $this->presences->tauxDuClub($now)['taux'], 'a_venir' => $this->seances->nombreAVenir($now)];
    }
}
```

Le langage métier reste celui du club (séance, pointage, excusé, effectif) dans les noms des interfaces.

### 6.4 Plan de migration vers le monolithe modulaire (estimé : 2 à 4 jours)

| Étape | Contenu | Durée estimée |
|---|---|---|
| 1 | Créer `src/<Module>/Slices/` et déplacer les 29 slices (déplacement + autoload) | 0,5 j |
| 2 | Écrire les 4 interfaces `*Api` (Membre, Seance, Presence, Evenement) | 1 j |
| 3 | Remplacer les lectures croisées (`Statistiques`, requêtes qui joignent `membre`) par des appels d'interface | 1 à 2 j |
| 4 | Déplacer les règles métier de `Shared/` vers leur module (`Regles`, `Postes`, `TypesSeance`, `Statistiques`) | 0,5 j |
| 5 | Ajouter un test d'architecture : aucune slice n'importe une classe d'un autre module hors `Api/` | 0,5 j |

### 6.5 Direction C (micro-services) : ce que ça donnerait

```mermaid
flowchart LR
  gw["Passerelle web"] --> id["Service Identite<br/>(base membres)"]
  gw --> pl["Service Planning<br/>(base séances)"]
  gw --> pr["Service Presences<br/>(base présences)"]
  gw --> ev["Service Evenements<br/>(base événements)"]
  pr -- HTTP --> pl
  pr -- HTTP --> id
```

Le tableau de bord ferait au moins 3 appels réseau par affichage ; une « présence » référence un membre et une séance qui vivent dans d'autres bases (cohérence à gérer à la main). Pour un club de cette taille et une poignée d'utilisateurs, c'est un coût sans bénéfice.

## 7. Recommandation

1. **Garder** l'architecture actuelle tant que le club reste dans cet ordre de grandeur : elle est simple, testée et sans couplage entre fonctionnalités.
2. **Réduire les deux faiblesses mesurées** sans changer d'architecture : centraliser la lecture d'une séance (7 duplications) et sortir les règles métier de `Shared/` quand elles dépassent un seuil.
3. **Passer au monolithe modulaire** (direction B) si l'un de ces signaux apparaît : une deuxième équipe, un module qui change beaucoup plus vite que les autres, ou des règles métier de présence qui se complexifient (quotas, licences, équipes multiples).
4. **Ne pas aller vers les micro-services** sans besoin de montée en charge ou d'équipes autonomes.
