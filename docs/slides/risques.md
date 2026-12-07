# Slide 5 - Risque par livrable

| Livrable | Risqué ? | Pourquoi |
|---|---|---|
| Paiement du panier (stock + commande + paiement + facture) | **Risqué** (intégrité, sécurité) | doit être atomique : pas de stock débité sans commande, ni de commande payée sans facture, ni de double vente du dernier article |
| Limitation des tentatives de connexion | Risqué (sécurité) | trop strict : on bloque un vrai joueur ; trop laxiste : force brute ; ne doit pas révéler si un e-mail existe |
| Exports CSV | **Risqué** (sécurité) | injection de formules dans Excel |
| Cohérence des statistiques | Moyen | une formule différente par écran ruinerait la confiance |
| Séances récurrentes | Moyen | génération de doublons ou de séances passées |
| Rapidité des pages (< 0,5 s) | Moyen (performance) | calendrier et tableau de bord font plusieurs requêtes |
| Lancement local Docker | Moyen (infra) | dépend de la version de Docker et du port 8080 |
| Réponse à une séance, listes, fiches | Non risqué | CRUD simple |
| Événements, inscriptions | Non risqué | règle simple (date limite) |

| Prix et totaux d'une commande | Moyen | un changement de prix du catalogue ne doit pas modifier les commandes ni les factures |
| Création de produits, liste, panier, facture | Non risqué | règles simples, couvertes par tests |

Décision : un POC par livrable risqué ou moyen, un seul détaillé en slide 7 : **le paiement du panier**.
