# Slide 3 - Priorisation des besoins et couverture

## Méthode MoSCoW

| Priorité | Besoin fonctionnel | Couvert en v1 |
|---|---|---|
| Doit | Connexion et rôles (membre, coach, admin) | oui |
| Doit | Créer / modifier / annuler une séance | oui |
| Doit | Répondre à une séance ; liste des participants | oui |
| Doit | Pointage réel le jour J | oui |
| Devrait | Séances récurrentes, calendrier mensuel | oui |
| Devrait | Événements et inscriptions | oui |
| Devrait | Taux de présence, tableau de bord | oui |
| Devrait | Boutique : catalogue, panier, paiement simulé, facture | oui (module par contexte) |
| Pourrait | Export CSV | oui |
| Ne sera pas en v1 | Notifications e-mail / SMS | **écarté** : nécessite un service externe |
| Ne sera pas en v1 | Paiement réel par carte (prestataire bancaire) | **écarté** : conformité (PCI-DSS) ; interface `PrestatairePaiement` prête |
| Ne sera pas en v1 | Paiement des licences et cotisations | **écarté** : hors périmètre, risque réglementaire |
| Ne sera pas en v1 | Livraison, frais de port, retours, codes promo | **écarté** : retrait au club en v1 |
| Ne sera pas en v1 | Tailles et variantes par produit | **écarté** : un produit = une référence en v1 |
| Ne sera pas en v1 | Application mobile native | **écarté** : site adapté mobile suffisant |
| Ne sera pas en v1 | Composition d'équipe et feuille de match | **écarté** : à valider avec les coachs |

## Besoins non fonctionnels

| Besoin | Priorité | Couverture |
|---|---|---|
| Sécurité de connexion (blocage, mot de passe haché, CSRF) | Doit | oui (voir livrable risqué) |
| Rapidité (moins de 0,5 s) | Devrait | oui (cache des routes, pagination) |
| Lancement 100 % local | Doit | oui (ports liés à 127.0.0.1) |
| Cohérence des chiffres | Doit | oui (`Shared/Statistiques`) |
| Intégrité du paiement (stock, commande, paiement, facture) | Doit | oui (transaction unique) |
| Frontières entre modules | Devrait | oui (test d'architecture) |
| Testabilité | Devrait | oui (528 vérifications) |
| Sauvegarde automatique de la base | Pourrait | écarté en v1 (dump manuel) |
