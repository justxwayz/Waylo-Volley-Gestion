# TP2 - Vertical slices dans Waylo Volley Gestion

Méthode : agent `vertical-slice-analyst` (`.claude/agents/vertical-slice-analyst.md`). Chiffres « mesurés » = relevés dans le code ; « estimé » = hypothèse.

## Sommaire
1. Diagnostic : Waylo est déjà en vertical slices
2. Projection : ce que donne le découpage, slice par slice
3. Gabarit d'une slice
4. Règles de dépendance et vérification
5. Avantages et inconvénients (cas réels)
6. Vertical slices et IA générative
7. Pistes d'amélioration

---

## 1. Diagnostic

L'application a été construite **dès le départ** en vertical slices. La projection demandée par le TP consiste donc à mesurer ce découpage, à le comparer à une architecture en couches, et à identifier ce qui reste à améliorer.

| Mesure | Valeur |
|---|---|
| Slices (`Modules/*/*`) | 37 dans 9 modules |
| Code des slices hors tests | 3 137 lignes, soit environ 85 lignes par slice |
| Noyau partagé `Shared/` | 23 fichiers, 1 159 lignes |
| Dépendances slice → slice d'un autre module hors `Api/` | 0 (test d'architecture) |
| Usage du noyau par les slices | `Html` 144 appels, `Ui` 135, `Response` 53, `Router` 48, `Layout` 34, `Icones` 21, `Roles` 17, `Statistiques` 13, `Regles` 13, `Postes` 13 |
| Fichiers à créer pour une nouvelle fonctionnalité | 3 à 4 (`Route`, `Handler`, `View`, `Test`), aucun fichier central modifié |

## 2. Projection : comparaison avec une architecture en couches

Même fonctionnalité, « pointer la présence réelle » :

| | Architecture en couches | Vertical slice (Waylo) |
|---|---|---|
| Fichiers touchés | `controllers/PresenceController`, `models/Presence`, `views/pointage.php`, `routes.php`, `tests/` | `Modules/Presences/PointerPresenceReelle/` uniquement |
| Où est la règle « séance commencée et non annulée » ? | dans le contrôleur ou le modèle, mêlée aux autres | dans `PointerPresenceReelleHandler` |
| Ajout d'une fonctionnalité | modifier un fichier de routes et plusieurs dossiers | ajouter un dossier |
| Suppression | retrouver les morceaux dans 4 couches | supprimer le dossier |

```mermaid
flowchart LR
  subgraph couches["En couches"]
    c1[Controllers] --> c2[Services] --> c3[Models] --> c4[(DB)]
  end
  subgraph slices["En slices (Waylo)"]
    s1["CreerSeance<br/>Route+Handler+View+Test"]
    s2["PointerPresenceReelle<br/>Route+Handler+View+Test"]
    s3["VoirCalendrier<br/>Route+Handler+View+Test"]
  end
  s1 & s2 & s3 --> sh["Shared/"]
  sh --> db[("DB")]
```

## 3. Gabarit d'une slice

```text
Modules/<Module>/<NomDeLaFonctionnalite>/
  Route.php          chemin, rôle requis, entrée de menu, run(Context)
  <Nom>Handler.php   règles métier + SQL, retourne des données
  <Nom>View.php      HTML (via Html:: et Ui::)
  <Nom>Test.php      tests sur SQLite en mémoire
```

```php
// Route.php : l'unique point d'entrée de la slice
return [
  '/pointage' => [
    'role' => 'coach',
    'menu' => ['Pointage', 40, 'Coach', 'check'],
    'run'  => fn(Context $c) => PointerPresenceReelleView::rendre($c,
                 (new PointerPresenceReelleHandler($c->db))->handle($c)),
  ],
];
```

## 4. Règles de dépendance et vérification

1. Une slice dépend de `Shared/`, de son module et de l'`Api/` des autres modules.
2. Une slice n'appelle jamais le `Handler` ou la `View` d'un autre module.
3. `Shared/` ne dépend d'aucun module.
4. Dans la boutique, un module ne lit que ses propres tables.

Vérification : `tests/ArchitectureTest.php` (528 vérifications au total, 0 en échec) cherche dans chaque module les classes internes des autres modules, et vérifie que la boutique ne touche que ses tables. Une règle, un test.

## 5. Avantages et inconvénients (cas réels)

### Avantages

| Avantage | Cas réel |
|---|---|
| Changement localisé | la refonte de `VoirCalendrier` (grille mensuelle, jours voisins, fiche rapide) n'a modifié que sa slice et `Shared/Ui` |
| Ajout sans toucher l'existant | `ListerSeances`, `VoirEffectif`, `VoirFicheJoueur` ajoutés sans modifier une autre slice |
| Lecture facile | une fonctionnalité de 80 lignes tient en tête ; on ouvre un dossier |
| Tests ciblés | 528 vérifications, lançables par slice, sans MySQL |
| Suppression facile | supprimer le dossier + sa ligne de menu disparaît (le `Router` redécouvre) |
| Intégration d'un nouveau développeur | un tableau « slice → rôle → règle » suffit (README) |

### Inconvénients

| Inconvénient | Cas réel |
|---|---|
| Duplication | la lecture d'une séance par identifiant existe dans 7 des 10 handlers qui lisent `seance` |
| Changement transversal coûteux | remplacer `presence.venu` par les 4 statuts de `presence_reelle` touche aujourd'hui 9 fichiers hors tests (mesuré) et une migration |
| Le noyau grossit | `Shared/` : 22 fichiers, 1 140 lignes, mêlant technique et règles métier |
| Cohérence des chiffres | les statistiques devaient être identiques partout ; il a fallu les centraliser dans `Shared/Statistiques` (exception volontaire à l'isolement) |
| Pas de frontière de domaine | une slice peut lire n'importe quelle table |

## 6. Vertical slices et IA générative

| Sujet | Apport ou risque | Pratique recommandée |
|---|---|---|
| Contexte | **Apport** : l'IA n'a besoin de lire que le dossier de la slice + `Shared/` ; moins d'erreurs, moins de tokens | donner à l'IA le chemin de la slice et la liste des fonctions de `Shared/` utilisées |
| Gabarit | **Apport** : une slice existante sert d'exemple ; l'IA génère `Route/Handler/View/Test` cohérents | « crée une slice sur le modèle de `AnnulerEvenement` » |
| Tests | **Apport** : chaque slice porte ses tests ; on valide le code généré fonctionnalité par fonctionnalité | exiger le test dans la même demande, lancer `php tests/run.php` |
| Isolement des erreurs | **Apport** : une erreur de l'IA reste dans un dossier | relire le diff d'un seul dossier |
| Duplication | **Risque** : l'IA recopie volontiers une requête plutôt que de factoriser | demander explicitement de réutiliser `Shared/` ; revue de la duplication |
| Dérive du noyau | **Risque** : l'IA ajoute des helpers à `Shared/` pour une seule slice | règle : on n'ajoute à `Shared/` qu'à partir de 3 usages |
| Règle transversale | **Risque** : l'IA modifie une slice et oublie les autres qui partagent la règle | centraliser la règle (cas `Statistiques`) et la tester |
| Compréhension | **Risque** : code généré non relu | relecture obligatoire ; les slices courtes la rendent réaliste |
| Fiche pour l'IA | **Apport** | `.claude/agents/` décrit les règles de l'architecture à respecter |

## 7. Pistes d'amélioration

| Piste | Gain | Coût estimé |
|---|---|---|
| ~~Test d'architecture automatique~~ fait : `tests/ArchitectureTest.php` | garde les frontières | fait |
| Centraliser « lire une séance » dans `Shared/SeanceDonnees` | supprime 7 duplications | 1 à 2 h |
| Seuil de 3 usages avant d'ajouter à `Shared/` | freine la croissance du noyau | 0 (règle d'équipe) |
| Étendre la propriété des tables aux 5 modules du club | frontières complètes | 1 à 2 jours (TP1 §6.3) |

## 8. Cas pratique : la boutique ajoutée en vertical slices

| Besoin | Slice | Module | Fichiers |
|---|---|---|---|
| Créer un produit | `CreerProduit` | Catalogue | Route, Handler, View, Test |
| Voir la vitrine | `ListerProduits` | Catalogue | idem |
| Mettre au panier | `AjouterAuPanier` | Commande | Route, Handler, Test |
| Voir / modifier le panier | `VoirPanier`, `RetirerDuPanier` | Commande | idem |
| Payer | `PayerPanier` | Paiement | Route, Handler, `PrestatairePaiement`, `PrestataireSimule`, Test |
| Facturer | `GenererFacture` | Facturation | Route, Handler, View, Test |

Trois slices (`PayerPanier`, `GenererFacture`, `AjouterAuPanier`) appellent d'autres modules : c'est le point où l'IA a tendance à recopier du SQL. La règle « seulement via `Api/` » est donc vérifiée par test.
