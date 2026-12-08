# Modélisation des flux (C8)

## 1. Flux de données — vue d'ensemble (niveau 0)

Acteurs externes, traitements principaux, stockage.

```mermaid
flowchart LR
  J[Joueur]
  C[Coach]
  A[Administrateur]
  P[Prestataire de paiement<br/>simulé]
  subgraph W[Application Waylo Volley]
    ID((Identité))
    PL((Planning))
    PR((Présences))
    EV((Événements))
    PI((Pilotage))
    BO((Boutique))
  end
  DB[(Base MySQL)]
  J -- "identifiants, réponses, achats" --> W
  C -- "pointage, séances" --> W
  A -- "membres, produits, événements" --> W
  W -- "pages, exports CSV, facture" --> J
  W -- "pages, exports CSV" --> C
  W -- "pages, exports CSV" --> A
  BO -- "montant, référence de commande" --> P
  P -- "accepté ou refusé" --> BO
  ID & PL & PR & EV & PI & BO <--> DB
```

## 2. Flux de données — niveau 1 : la boutique

| Flux | Émetteur | Destinataire | Donnée transportée | Stockage |
|---|---|---|---|---|
| F1 | Joueur | Commande | Produit et quantité | `panier_ligne` |
| F2 | Commande | Catalogue | Contrôle du produit et du stock | lecture `produit` |
| F3 | Paiement | Commande | Création de la commande, prix figés | `commande`, `commande_ligne` |
| F4 | Paiement | Prestataire | Montant, référence | — (aucune donnée bancaire) |
| F5 | Prestataire | Paiement | Accepté ou refusé, référence, banque | `paiement` |
| F6 | Paiement | Catalogue | Retrait du stock si `stock >= quantité` | `produit` |
| F7 | Paiement | Facturation | Demande d'émission, banque | `facture` |
| F8 | Facturation | Joueur | Facture : numéro, date, lieu, banque, débiteur, tampon | — |

## 3. Flux de bout en bout : acheter un maillot

```mermaid
sequenceDiagram
  actor J as Joueur
  participant PA as Paiement
  participant CO as Commande
  participant CA as Catalogue
  participant PS as Prestataire simulé
  participant FA as Facturation
  J->>PA: Payer mon panier
  PA->>CO: Lignes du panier
  PA->>PA: Début de transaction
  PA->>CO: Créer la commande (prix figés)
  PA->>PS: Encaisser le montant
  alt refusé
    PS-->>PA: refusé
    PA->>CO: Commande annulée
    PA-->>J: Paiement refusé, panier conservé
  else accepté
    PS-->>PA: accepté, banque, référence
    PA->>CA: Retirer le stock (stock >= quantité)
    PA->>CO: Commande payée, panier vidé
    PA->>FA: Émettre la facture
    FA-->>PA: numéro F-AAAA-NNNNN
    PA->>PA: Fin de transaction
    PA-->>J: Facture affichée
  end
```

## 4. Flux de bout en bout : connexion avec protection

```mermaid
flowchart TD
  A[Saisie e-mail et mot de passe] --> B{Compte bloqué ?}
  B -- oui --> X[Refus, HTTP 429]
  B -- non --> C{Mot de passe correct ?}
  C -- non --> D[Compter l'échec, bloquer au palier atteint]
  D --> E[Message identique pour e-mail inconnu ou faux]
  C -- oui --> F[Remise à zéro des échecs, session ouverte]
  F --> G[Tableau de bord]
```

## 5. Flux de bout en bout : une séance

```mermaid
flowchart LR
  A[Admin crée la séance ou la saison] --> B[Joueurs répondent<br/>présent / peut-être / absent]
  B --> C[Coach consulte les répondants]
  C --> D[Jour J : coach pointe<br/>présent, retard, absent, excusé]
  D --> E[Statistiques : taux de présence unique]
  E --> F[Tableau de bord, fiche joueur, export CSV]
```
