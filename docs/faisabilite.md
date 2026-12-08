# Étude de faisabilité (C3)

## 1. Ressources disponibles face à la charge (Cr3.1)

> Les durées, charges et délais de cette section sont des **estimations de planification** posées pour l'exercice, pas des mesures.

| Ressource | Disponible | Utilisée | Commentaire |
|---|---|---|---|
| Humaine : développement | 1 personne | 1 personne | Aucun renfort prévu ; périmètre limité en conséquence |
| Humaine : recette et conseil métier | 1 coach, 1 joueur, 1 trésorier (2 h chacun) | 6 h au total | Pour valider besoins et factures |
| Matérielle : poste de développement | 1 ordinateur, Docker | Docker Compose, 2 conteneurs | Aucun serveur dédié |
| Logicielle | PHP 8.3, MySQL 8.4, aucune dépendance Composer | idem | Pas de licence à payer |
| Budget | 0 € (v1 locale) | 0 € | Hébergement et vrai prestataire de paiement : à chiffrer en v2 |
| Délai | 5 semaines | voir calendrier | Livraison de la v1 en local |

| Module | Charge estimée (jours) | Complexité | Risque principal |
|---|---|---|---|
| Identité (8 slices) | 4 | Moyenne | Sécurité de connexion |
| Planning (7 slices) | 4 | Moyenne | Récurrence |
| Présences (5 slices) | 3 | Moyenne | Cohérence des statistiques |
| Événements (6 slices) | 2 | Faible | — |
| Pilotage (3 slices) | 2 | Faible | Performance |
| Boutique : Catalogue, Commande, Paiement, Facturation (8 slices) | 6 | Élevée | Intégrité du paiement |
| Tests, documentation, déploiement | 4 | Moyenne | — |
| **Total** | **25 jours** | | Sur 25 jours ouvrés disponibles : charge à 100 %, sans marge |

Conséquence : le périmètre v1 est tenu strictement (7 besoins écartés, voir `docs/besoins.md`) ; toute nouvelle demande passe par un arbitrage.

## 2. Évaluation technique scorée (Cr3.2)

Notation de 1 (mauvais) à 5 (excellent), pondérée par l'importance pour Waylo (somme des poids : 10).

| Critère | Poids | Monolithe modulaire (retenu) | Monolithe en couches | Micro-services |
|---|---|---|---|---|
| Compatibilité avec le contexte (1 développeur, local) | 3 | 5 | 5 | 1 |
| Sécurité et intégrité (transactions) | 3 | 5 | 4 | 2 |
| Maintenabilité (frontières claires) | 2 | 4 | 2 | 4 |
| Performance | 1 | 4 | 4 | 3 |
| Évolutivité (extraire un service plus tard) | 1 | 4 | 2 | 5 |
| **Score pondéré sur 5** | 10 | **4,6** | **3,7** | **2,3** |

Calcul pour le monolithe modulaire : (3×5 + 3×5 + 2×4 + 1×4 + 1×4) / 10 = 4,6. Les micro-services sont écartés : la « prime » d'exploitation (voir `docs/veille.md`, S4) n'est pas justifiée pour un club d'une personne de développement.

## 3. Risques scorés

Probabilité et impact de 1 à 5 ; criticité = produit ; au-dessus de 12 : traité en priorité.

| Risque | Proba | Impact | Criticité | Parade | Résiduel |
|---|---|---|---|---|---|
| Paiement non atomique (stock débité sans commande) | 3 | 5 | 15 | Transaction unique + tests | Faible |
| Compte volé par force brute | 3 | 4 | 12 | Blocage par paliers, mot de passe haché | Faible |
| Injection de formules dans un export CSV | 2 | 4 | 8 | Neutralisation des cellules, test dédié | Faible |
| Surcharge d'une personne (25 jours sur 25) | 4 | 3 | 12 | Périmètre figé, arbitrage des ajouts | Moyen |
| Facture non conforme (numérotation, mentions) | 3 | 3 | 9 | Séquence continue, mentions figées, validation trésorier | Faible |
| Version de PHP qui sort du support | 3 | 3 | 9 | Migration vers 8.4 au backlog | Moyen |
| Pages lentes avec la croissance | 2 | 3 | 6 | Mesures à x20 (51 ms au plus), pagination | Faible |

## 4. Note de faisabilité globale (Cr3.3)

| Dimension | Note |
|---|---|
| Technique | Haute : toutes les briques sont maîtrisées, 535 tests verts, prototype complet |
| Ressources | Moyenne : une personne, aucune marge dans le planning |
| Réglementaire | Moyenne : paiement simulé, facture conforme dans son principe, à valider par le trésorier |
| Financière | Haute : coût de la v1 nul |
| **Faisabilité globale** | **Haute pour la v1 locale ; moyenne pour une mise en production réelle** (hébergement, vrai paiement, validation juridique) |

Condition de réussite : maintenir le périmètre ; réexaminer la faisabilité avant toute mise en production.
