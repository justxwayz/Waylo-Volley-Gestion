# Modélisation des données (C7)

Le modèle est décrit à trois niveaux : le **MCD** (concepts et liens, sans détail technique), le **MLD** (tables, clés, relations) et le **dictionnaire de données** (chaque colonne). Source de vérité : `db/01-schema.sql`.

## 1. Modèle conceptuel (MCD)

```mermaid
erDiagram
  MEMBRE ||--o{ PRESENCE : "répond / est pointé"
  SEANCE ||--o{ PRESENCE : "concerne"
  MEMBRE |o--o{ SEANCE : "entraîne"
  MEMBRE ||--o{ INSCRIPTION_EVENEMENT : "s'inscrit"
  EVENEMENT ||--o{ INSCRIPTION_EVENEMENT : "reçoit"
  MEMBRE ||--o{ PANIER_LIGNE : "remplit"
  PRODUIT ||--o{ PANIER_LIGNE : "est placé dans"
  MEMBRE ||--o{ COMMANDE : "passe"
  COMMANDE ||--|{ COMMANDE_LIGNE : "contient"
  PRODUIT ||--o{ COMMANDE_LIGNE : "est vendu dans"
  COMMANDE ||--o{ PAIEMENT : "est réglée par"
  COMMANDE ||--o| FACTURE : "donne lieu à"
```

Lecture : un membre répond à plusieurs séances ; une séance a plusieurs réponses ; une commande contient au moins une ligne, peut avoir plusieurs tentatives de paiement et au plus une facture. `TENTATIVE_CONNEXION` est indépendante (suivi des échecs par adresse e-mail, y compris inconnue).

## 2. Modèle logique (MLD)

Notation : **clé primaire**, #clé étrangère.

| Table | Module propriétaire | Clé primaire | Clés étrangères | Unicité / contraintes |
|---|---|---|---|---|
| `membre` | Identité | id | — | email unique |
| `seance` | Planning | id | #entraineur_id → membre | index sur debut |
| `presence` | Présences | id | #membre_id → membre ; #seance_id → seance | unique (membre_id, seance_id) |
| `tentative_connexion` | Identité | email | — | — |
| `evenement` | Événements | id | — | index sur debut |
| `inscription_evenement` | Événements | id | #membre_id → membre ; #evenement_id → evenement | unique (membre_id, evenement_id) |
| `produit` | Catalogue | id | — | prix et stock non négatifs (entiers non signés) |
| `panier_ligne` | Commande | (membre_id, produit_id) | #membre_id → membre ; #produit_id → produit | une ligne par produit et par membre |
| `commande` | Commande | id | #membre_id → membre | — |
| `commande_ligne` | Commande | id | #commande_id → commande | nom et prix figés à l'achat |
| `paiement` | Paiement | id | #commande_id → commande | — |
| `facture` | Facturation | id | #commande_id → commande | commande_id unique ; numero unique ; unique (annee, sequence) |

Règles d'intégrité : montants en centimes entiers ; une commande payée a exactement un paiement accepté et une facture ; le stock ne descend jamais sous zéro (condition `stock >= quantité` dans la requête) ; rien n'est supprimé : une séance, un événement ou une commande s'annule, un membre se désactive.

## 3. Dictionnaire de données

### `membre` (module Identité)

| Colonne | Type | Obligatoire | Description |
|---|---|---|---|
| `id` | INT | oui | Identifiant du membre |
| `nom` | VARCHAR(100) | oui | Nom affiché |
| `email` | VARCHAR(150) | oui | Adresse de connexion, unique |
| `mot_de_passe` | VARCHAR(255) | oui | Mot de passe haché (jamais en clair) |
| `role` | ENUM('membre','coach','admin') | oui | Droits : membre, coach ou admin |
| `actif` | TINYINT(1) | oui | 1 = compte actif, 0 = désactivé |
| `poste` | ENUM('passeur','reception_attaque','central','pointu','libero') | non | Poste de volley (facultatif) |
| `numero_maillot` | TINYINT | non | Numéro de maillot (facultatif) |
| `cree_le` | DATETIME | oui | Date de création |

### `seance` (module Planning)

| Colonne | Type | Obligatoire | Description |
|---|---|---|---|
| `id` | INT | oui | Identifiant |
| `titre` | VARCHAR(150) | oui | Intitulé |
| `debut` | DATETIME | oui | Début |
| `fin` | DATETIME | oui | Fin |
| `lieu` | VARCHAR(150) | oui | Lieu |
| `statut` | ENUM('prevue','annulee') | oui | prévue ou annulée (jamais supprimée) |
| `type` | ENUM('technique','physique','jeu','match') | oui | technique, physique, jeu ou match |
| `entraineur_id` | INT | non | Coach responsable (facultatif) |
| `cree_le` | DATETIME | oui | Date de création |

### `presence` (module Présences)

| Colonne | Type | Obligatoire | Description |
|---|---|---|---|
| `id` | INT | oui | Identifiant |
| `membre_id` | INT | oui | Membre concerné |
| `seance_id` | INT | oui | Séance concernée |
| `reponse` | ENUM('present','absent','peut_etre') | non | Réponse annoncée du membre |
| `reponse_le` | DATETIME | non | Date de la réponse |
| `presence_reelle` | ENUM('present','retard','absent','excuse') | non | Pointage du jour J |

### `tentative_connexion` (module Identité)

| Colonne | Type | Obligatoire | Description |
|---|---|---|---|
| `email` | VARCHAR(150) | oui | Adresse testée (même inconnue) |
| `echecs` | INT | oui | Échecs consécutifs |
| `niveau` | INT | oui | Palier de blocage atteint |
| `bloque_jusqu` | DATETIME | non | Fin du blocage |
| `maj_le` | DATETIME | oui | Dernière tentative |

### `evenement` (module Événements)

| Colonne | Type | Obligatoire | Description |
|---|---|---|---|
| `id` | INT | oui | Identifiant |
| `titre` | VARCHAR(150) | oui | Intitulé |
| `description` | TEXT | non | Détail |
| `debut` | DATETIME | oui | Début |
| `fin` | DATETIME | oui | Fin |
| `lieu` | VARCHAR(150) | oui | Lieu |
| `date_limite` | DATETIME | oui | Dernier jour d'inscription |
| `statut` | ENUM('prevu','annule') | oui | prévu ou annulé |
| `cree_le` | DATETIME | oui | Date de création |

### `inscription_evenement` (module Événements)

| Colonne | Type | Obligatoire | Description |
|---|---|---|---|
| `id` | INT | oui | Identifiant |
| `membre_id` | INT | oui | Membre inscrit |
| `evenement_id` | INT | oui | Événement |
| `inscrit_le` | DATETIME | oui | Date d'inscription |

### `produit` (module Catalogue)

| Colonne | Type | Obligatoire | Description |
|---|---|---|---|
| `id` | INT | oui | Identifiant |
| `nom` | VARCHAR(120) | oui | Nom du produit |
| `description` | VARCHAR(500) | oui | Description |
| `categorie` | ENUM('maillot','vetement','equipement','goodies') | oui | maillot, vêtement, équipement ou goodies |
| `prix_centimes` | INT | oui | Prix en centimes |
| `stock` | INT | oui | Quantité disponible |
| `actif` | TINYINT(1) | oui | 1 = en vente |
| `cree_le` | DATETIME | oui | Date de création |

### `panier_ligne` (module Commande)

| Colonne | Type | Obligatoire | Description |
|---|---|---|---|
| `membre_id` | INT | oui | Propriétaire du panier |
| `produit_id` | INT | oui | Produit |
| `quantite` | INT | oui | Quantité |

### `commande` (module Commande)

| Colonne | Type | Obligatoire | Description |
|---|---|---|---|
| `id` | INT | oui | Identifiant |
| `membre_id` | INT | oui | Acheteur |
| `statut` | ENUM('en_attente','payee','annulee') | oui | en attente, payée ou annulée |
| `total_centimes` | INT | oui | Total en centimes |
| `passee_le` | DATETIME | oui | Date de la commande |

### `commande_ligne` (module Commande)

| Colonne | Type | Obligatoire | Description |
|---|---|---|---|
| `id` | INT | oui | Identifiant |
| `commande_id` | INT | oui | Commande |
| `produit_id` | INT | oui | Produit commandé |
| `nom_produit` | VARCHAR(120) | oui | Nom figé à l'achat |
| `prix_unitaire_centimes` | INT | oui | Prix figé à l'achat |
| `quantite` | INT | oui | Quantité |

### `paiement` (module Paiement)

| Colonne | Type | Obligatoire | Description |
|---|---|---|---|
| `id` | INT | oui | Identifiant |
| `commande_id` | INT | oui | Commande payée |
| `montant_centimes` | INT | oui | Montant |
| `statut` | ENUM('accepte','refuse') | oui | accepté ou refusé |
| `reference` | VARCHAR(40) | oui | Référence du prestataire (simulé) |
| `tente_le` | DATETIME | oui | Date de la tentative |

### `facture` (module Facturation)

| Colonne | Type | Obligatoire | Description |
|---|---|---|---|
| `id` | INT | oui | Identifiant |
| `commande_id` | INT | oui | Commande facturée (une seule facture) |
| `annee` | SMALLINT | oui | Année de la séquence |
| `sequence` | INT | oui | Rang dans l'année, continu |
| `numero` | VARCHAR(20) | oui | Numéro F-AAAA-NNNNN, unique |
| `total_centimes` | INT | oui | Total facturé |
| `emise_le` | DATETIME | oui | Date d'émission |
| `lieu` | VARCHAR(80) | oui | Lieu d'émission |
| `banque` | VARCHAR(60) | oui | Banque débitée |
| `debiteur` | VARCHAR(120) | oui | Nom du débiteur |
