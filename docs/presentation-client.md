# Présentation client — Waylo Volley (13 slides)

Public : un client non technique (bureau du club). Durée visée : 20 à 25 minutes, ~1,5 à 2 minutes par slide.
Diaporama publié sous forme d'artifact « Waylo Volley — présentation client » ; chaque slide porte ses notes orateur.

Fil conducteur : contexte → besoins → objectifs → périmètre → solution → fonctions (séances, boutique, paiement) → choix techniques → fiabilité → risques → suite.

| # | Slide | Message à faire passer | Support visuel |
|---|-------|------------------------|----------------|
| 1 | Couverture | Waylo Volley : un outil unique pour le club | Titre |
| 2 | Contexte | Aujourd'hui des outils dispersés ; avec Waylo, un seul endroit | Tableau avant / après |
| 3 | Besoins | Besoins priorisés (100 / 93 / 86 / 79 %), 16 sur 18 couverts (89 %) ; entretiens et enquête simulés pour l'exercice | Indicateurs |
| 4 | Objectifs | Objectifs mesurables et leur cible | Tableau |
| 5 | Périmètre | Ce qui est inclus en v1 et ce qui est reporté | Deux colonnes |
| 6 | Solution | Deux univers (club, boutique) sur un socle commun | Schéma en blocs |
| 7 | Séances et présences | Parcours en 5 étapes, de la création au suivi | Étapes + capture réelle |
| 8 | Boutique | 12 produits, 4 catégories, stock contrôlé, prix figés | Capture réelle |
| 9 | Paiement | Achat « tout ou rien », refus géré, facture automatique, aucune donnée bancaire | Flux + capture de facture |
| 10 | Choix techniques | Choix comparés et justifiés (monolithe modulaire 4,6 / PHP 4,8 / MySQL 4,8) | Tableau |
| 11 | Fiabilité | 535 vérifications, 0 échec ; 51 ms max pour 500 ms visés ; 7 protections OWASP ; 0 € | Indicateurs |
| 12 | Risques et faisabilité | Risques notés par gravité ; faisabilité haute en local, moyenne en production ; 25 jours sur 25 | Tableau + badges |
| 13 | Suite | Trois étapes et trois décisions attendues | Frise + liste |

## Honnêteté des chiffres

- Entretiens, enquête et abonnements : simulés, signalés comme tels dans les slides.
- Performances : mesurées dans le processus PHP avec les données de démonstration, sans réseau ni MySQL (voir `tools/benchmark.php`).
- Charge de 25 jours : estimation, sans marge.

## Questions probables

- « Peut-on payer pour de vrai ? » Pas en v1 : l'interface de paiement est prête à accueillir un prestataire réel.
- « Que se passe-t-il si le paiement échoue ? » Rien n'est débité, le panier est conservé, aucune facture n'est émise.
- « La facture est-elle conforme ? » Mentions à valider avec le trésorier avant la mise en ligne.
