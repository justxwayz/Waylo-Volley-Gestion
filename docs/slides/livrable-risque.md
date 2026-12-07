# Slide 7 - Le livrable risqué : le paiement du panier

**Critère technique : intégrité des données (et sécurité du paiement).**

## Exigences
1. Contrôler le stock avant de payer, puis au moment de débiter.
2. Figer les prix dans la commande à l'instant du paiement.
3. Paiement **accepté** : stock débité, commande « payée », panier vidé, facture émise.
4. Paiement **refusé** : tentative tracée, commande annulée, panier et stock intacts.
5. Incident au milieu (dernier exemplaire pris entre-temps) : **rien n'est débité**.
6. Aucune donnée bancaire dans l'application ; prestataire derrière une interface.

## Décision
Transaction SQL unique (POC B, slide 6), prestataire simulé derrière `PrestatairePaiement`.

```mermaid
sequenceDiagram
  participant S as PayerPanier
  participant C as CommandeApi
  participant P as PrestatairePaiement
  participant K as CatalogueApi
  participant F as FacturationApi
  S->>C: lignesPanier(membre)
  S->>S: BEGIN
  S->>C: creerCommande (prix figés)
  S->>P: encaisser(total)
  alt refusé
    S->>C: changerStatut(annulee)
    S->>S: COMMIT (tentative tracée)
  else accepté
    S->>K: retirerStock (stock >= q)
    S->>C: changerStatut(payee), viderPanier
    S->>F: emettre(commande)
    S->>S: COMMIT
  end
```

## Preuve
```text
Modules/Paiement/PayerPanier/PayerPanierHandler.php
Modules/Paiement/PayerPanier/PayerPanierTest.php   15 vérifications : succès, stock, refus, course sur le dernier exemplaire
php tests/run.php                                   528 OK, 0 en échec
```

## Critères d'acceptation
| Critère | Vérifié par |
|---|---|
| Paiement accepté : stock -q, facture créée, panier vide | `PayerPanierTest` |
| Refus (> 500 €) : panier conservé, stock intact, 0 facture | `PayerPanierTest` |
| Rupture pendant le paiement : transaction annulée | `PayerPanierTest` (prestataire qui vide le stock) |
| Prix de la commande indépendants du catalogue | `VoirMesCommandesTest`, `GenererFactureTest` |
| Jeton CSRF obligatoire, GET sans effet | `PayerPanierTest` |
| La slice ne touche que la table `paiement` | `ArchitectureTest` |

## Risques restants
Prestataire réel (conformité, clés), accès concurrents à fort volume (verrouillage de lignes à étudier), remboursements non couverts en v1.
