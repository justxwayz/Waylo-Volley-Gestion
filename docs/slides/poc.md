# Slide 6 - POC / spikes (simulés)

Les POC sont des comparaisons simulées : le but est de montrer la démarche, pas des mesures.

## Paiement du panier : garantir l'intégrité (livrable détaillé en slide 7)
| Solution | Principe | Pour | Contre | Verdict |
|---|---|---|---|---|
| A. Séquence sans transaction | débiter le stock, créer la commande, encaisser, facturer | trivial | un incident au milieu laisse stock débité sans commande | rejetée |
| B. **Transaction SQL unique** | tout dans `beginTransaction` / `commit`, `UPDATE stock ... WHERE stock >= q` | atomique, testable, sans service externe | suppose une seule base | **retenue** |
| C. Saga avec compensations | une étape par module, annulation en cas d'échec | compatible micro-services | complexité, états intermédiaires | rejetée en v1 (utile si extraction de la boutique) |
| D. File de messages + outbox | événements « commande payée » | découplage | infrastructure à héberger | rejetée |

Spike simulé sur la course « dernier exemplaire » : deux acheteurs simultanés ; la solution B décrémente avec une condition (`stock >= q`) et annule tout si une ligne échoue (cas couvert par `PayerPanierTest`).

## Prestataire de paiement
| Solution | Verdict |
|---|---|
| Intégrer un prestataire réel (carte) | rejetée en v1 : conformité PCI-DSS, clés secrètes |
| **Interface `PrestatairePaiement` + implémentation simulée** | **retenue** : le jour venu, on écrit une autre implémentation |
| Paiement en main propre (statut posé par l'admin) | possible en alternative simple |

## Limitation des tentatives de connexion (sécurité)
Table SQL par e-mail avec paliers (retenue) ; rejetés : compteur en session (contournable), Redis (service en plus), captcha tiers (dépendance externe).

## Exports CSV (sécurité)
Préfixer par `'` toute cellule commençant par `= + - @` (retenu, `Shared/Csv`) ; rejeté : écrire les valeurs telles quelles.

## Rapidité et infra
Cache de l'index des routes (retenu, en place) ; Docker Compose avec ports liés à `127.0.0.1` (retenu).
