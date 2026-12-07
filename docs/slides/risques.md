# Slide 5 - Risque par livrable

| Livrable | Risqué ? | Pourquoi |
|---|---|---|
| Limitation des tentatives de connexion | **Risqué** (sécurité) | trop strict : on bloque un vrai joueur ; trop laxiste : force brute ; ne doit pas révéler si un e-mail existe |
| Exports CSV | **Risqué** (sécurité) | injection de formules dans Excel |
| Cohérence des statistiques | Moyen | une formule différente par écran ruinerait la confiance |
| Séances récurrentes | Moyen | génération de doublons ou de séances passées |
| Rapidité des pages (< 0,5 s) | Moyen (performance) | calendrier et tableau de bord font plusieurs requêtes |
| Lancement local Docker | Moyen (infra) | dépend de la version de Docker et du port 8080 |
| Réponse à une séance, listes, fiches | Non risqué | CRUD simple |
| Événements, inscriptions | Non risqué | règle simple (date limite) |

Décision : un POC par livrable risqué ou moyen, un seul détaillé en slide 7.
