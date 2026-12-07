# Slide 1 - Contexte

**Projet** : application web de gestion d'un club de volley amateur (club de taille modeste : les données de démo comptent 17 comptes dont les joueurs, des coachs et un administrateur).

**Nouveau besoin : la boutique du club.** Vendre maillots, vêtements, équipement et goodies aux membres, directement depuis le site, sans prestataire externe.

**Situation de départ** : présences recueillies par messages de groupe et tableur ; personne ne sait fiablement qui vient, qui est venu, ni le taux de présence.

**Parties prenantes**
| Partie prenante | Intérêt |
|---|---|
| Joueurs | répondre vite, voir le planning, son historique |
| Coachs | savoir qui vient, pointer le jour J, exporter |
| Bureau / administrateurs | créer séances et événements, gérer les membres |
| Président et financeurs (mairie, sponsors) | justifier l'activité par des chiffres fiables ; financer l'équipement par la vente de merch |
| Trésorier | suivre les ventes et disposer de factures |
| Fournisseur d'hébergement / DSI du club | simplicité, coût, sécurité des données |

**Contraintes** : lancement local en Docker, aucune dépendance externe, PHP 8.3 + MySQL, 1 développeur, paiement simulé (aucune donnée bancaire).
