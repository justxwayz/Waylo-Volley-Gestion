# Plan de test et jeux de tests (C9)

## 1. Stratégie

| Niveau | Objet | Outil | Quand |
|---|---|---|---|
| Unitaire / slice | Règles métier de chaque fonctionnalité (`Handler`) et affichage (`View`) | `Modules/<Module>/<Slice>/<Slice>Test.php` | À chaque modification |
| Intégration | Routes complètes : rôle, redirection, CSRF, codes HTTP | `tests/SmokeTest.php`, `Route` testées par slice | À chaque modification |
| Architecture | Frontières entre modules, propriété des tables, slice complète | `tests/ArchitectureTest.php` | À chaque modification |
| Données | Cohérence du jeu de démonstration (stocks, factures, taux) | `tests/DonneesDemoTest.php` | À chaque régénération du seed |
| Performance | Temps de réponse des pages clés, montée en charge | `tools/benchmark.php` | Avant livraison |
| Recette | Parcours complets par un utilisateur (voir §4) | Manuelle, sur les comptes de démonstration | Avant livraison |

Commande unique : `php tests/run.php` (code de sortie non nul si un test échoue). Les tests utilisent SQLite en mémoire avec le même schéma ; aucune donnée réelle (conforme aux recommandations CNIL, `docs/veille.md`, S12).

## 2. Résultats actuels

**535 vérifications, 0 échec.**

| Module | Slices | Vérifications |
|---|---|---|
| Catalogue | 2 | 16 |
| Commande | 4 | 23 |
| Evenements | 6 | 40 |
| Facturation | 1 | 14 |
| Identite | 8 | 68 |
| Paiement | 1 | 16 |
| Pilotage | 3 | 24 |
| Planning | 7 | 80 |
| Presences | 5 | 44 |
| Transverses (`tests/`) | — | 210 |

## 3. Matrice besoin → tests

| Besoin | Slices testées | Vérifications associées |
|---|---|---|
| B01 Répondants d'une séance | `VoirListeParticipants` | 6 |
| B02 Pointage de la présence réelle | `PointerPresenceReelle` | 14 |
| B03 Réponse à une séance | `RepondrePresence` | 9 |
| B04 Calendrier et prochaine séance | `VoirCalendrier`, `VoirTableauDeBord` | 34 |
| B05 Historique de présences | `VoirMesPresences` | 6 |
| B06 Saison sans ressaisie | `CreerSeanceRecurrente` | 16 |
| B07 Annuler / désactiver | `AnnulerSeance`, `DesactiverMembre` | 15 |
| B08 Comptes protégés | `Connexion`, `ReinitialiserMotDePasse` | 24 |
| B09 Membres et rôles | `AjouterMembre`, `ListerMembres`, `ModifierMonProfil` | 27 |
| B10 Chiffres et exports | `ExporterPresences`, `ExporterMembres`, `VoirEffectif`, `VoirFicheJoueur` | 26 |
| B11 Événements | `CreerEvenement`, `InscrireEvenement`, `AnnulerEvenement`, `ListerEvenements`, `VoirDetailEvenement`, `ExporterInscritsEvenement` | 40 |
| B12 Achat sur le site | `ListerProduits`, `AjouterAuPanier`, `VoirPanier`, `RetirerDuPanier`, `VoirMesCommandes` | 28 |
| B13 Paiement sans donnée bancaire | `PayerPanier` | 16 |
| B14 Facture par achat | `GenererFacture` | 14 |
| B15 Aucune vente au-delà du stock | `AjouterAuPanier`, `PayerPanier` | 25 |
| B16 Catalogue | `CreerProduit` | 11 |
Tous les besoins B01 à B16 de `docs/besoins.md` ont au moins une fonctionnalité testée automatiquement.

## 4. Cas de test détaillés (extraits des scénarios critiques)

| Réf. | Scénario | Données d'entrée | Résultat attendu | Test |
|---|---|---|---|---|
| T01 | Connexion correcte | e-mail connu, bon mot de passe | Session ouverte | `Connexion` |
| T02 | Cinq échecs consécutifs | e-mail connu, mauvais mot de passe ×5 | Blocage ; refus même avec le bon mot de passe | `Connexion` : « pendant le blocage : refusé » |
| T03 | Compte bloqué | requête de connexion | HTTP 429 | `Connexion` : « route : compte bloqué => HTTP 429 » |
| T04 | Formulaire sans jeton | POST sans jeton CSRF | Refusé | tests de slices à écriture |
| T05 | Accès non autorisé | membre sur une route admin | HTTP 403 | tests « réservé aux admins (403) » |
| T06 | Séances récurrentes | 1 saison, jours et horaires | Séances créées, sans doublon, 120 au plus | `CreerSeanceRecurrente` |
| T07 | Réponse après la limite | réponse moins de 2 h avant | Refusée | `RepondrePresence` |
| T08 | Export CSV piégé | nom commençant par `=` | Cellule neutralisée | `CsvTest` |
| T09 | Paiement accepté | panier de 70 €, stock suffisant | Stock décrémenté, commande payée, panier vidé, facture émise | `PayerPanier` |
| T10 | Paiement refusé | total > 500 € | Commande annulée, panier conservé, aucune facture | `PayerPanier` |
| T11 | Dernier article | quantité > stock au moment du paiement | Rien n'est débité | `PayerPanier` |
| T12 | Facture | commande payée | Numéro continu, lieu, banque, débiteur, tampon | `GenererFacture` |
| T13 | Facture d'un autre membre | membre non propriétaire | 404 | `GenererFacture` |
| T14 | Numérotation continue | commande annulée entre deux ventes | Pas de trou, séquence à 1 chaque année | `GenererFacture` |
| T15 | Prix figé | prix du catalogue modifié après achat | Total de la facture inchangé | `GenererFacture` |
| T16 | Frontières | slice qui lit la table d'un autre module | Échec du test d'architecture | `ArchitectureTest` |

## 5. Jeux de données

| Jeu | Contenu | Usage |
|---|---|---|
| Démonstration (`db/demo/DonneesDemo.php` → `db/02-seed.sql`) | 17 comptes (1 admin, coachs, joueurs), 43 séances, 490 présences, 12 produits (1 en rupture, 1 en stock bas), 6 commandes payées avec paiement et facture | Démonstration, recette, contrôle de cohérence |
| Tests unitaires | Données minimales créées par `TestDb` à chaque test | Isolation : chaque test repart d'une base vide |
| Montée en charge | Jeu de démonstration multiplié (x20 : 340 membres, 860 séances, 9 800 présences) | `tools/benchmark.php` |

Déterministe : le même jeu est regénéré à l'identique ; aucune donnée personnelle réelle.

## 6. Critères d'acceptation chiffrés

| Critère | Seuil | Mesure actuelle | Verdict |
|---|---|---|---|
| Vérifications automatiques en échec | 0 | 0 | Atteint |
| Besoins avec au moins un test | 100 % | 16 sur 16 | Atteint |
| Temps de réponse d'une page | moins de 500 ms | 51 ms au plus (x20) | Atteint |
| Slices avec route et test | 100 % | 37 sur 37 (test d'architecture) | Atteint |
| Routes non publiques refusées à un visiteur | 100 % | toutes (`SmokeTest`, sur 38 routes) | Atteint |
| Cohérence boutique (stock, paiement, facture) | 0 incohérence | 0 | Atteint |

## 7. Limites
Pas de test de navigateur automatisé ni de test de charge HTTP sur le serveur réel ; recette manuelle documentée au §4 à exécuter avant livraison.
