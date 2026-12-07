# Slide 2 - Atelier d'impact mapping

Modèle : **Acteur → Impact (objectif métier) → Action (fonctionnalité) → Métrique**.

| Acteur | Impact (objectif métier) | Action (fonctionnalité / écran) | Métrique |
|---|---|---|---|
| Coach | Savoir qui vient avant la séance | Liste des participants (`VoirListeParticipants`) | 100 % des réponses visibles en 1 clic |
| Coach | Mesurer l'assiduité réelle | Pointage à 4 statuts le jour J (`PointerPresenceReelle`) | pointage d'une séance en moins de 1 min |
| Joueur | Répondre sans effort | Réponse présent / peut-être / absent (`RepondrePresence`) | réponse en 2 clics |
| Joueur | Ne pas rater une séance | Calendrier mensuel + prochaine séance (`VoirCalendrier`, tableau de bord) | prochaine séance visible dès la connexion |
| Administrateur | Planifier une saison sans ressaisie | Séances récurrentes (`CreerSeanceRecurrente`) | 1 saison créée en moins de 2 min |
| Administrateur | Éviter les erreurs de gestion | Annuler au lieu de supprimer ; désactiver un membre | 0 donnée perdue |
| Administrateur | Protéger les comptes | Limitation des tentatives de connexion | blocage après 5 échecs |
| Président / financeurs | Justifier l'activité | Taux de présence du club, export CSV | chiffres identiques sur tous les écrans |
| Joueur | Acheter l'équipement du club facilement | Boutique, panier, paiement (`ListerProduits`, `AjouterAuPanier`, `PayerPanier`) | achat complet en moins de 2 min |
| Joueur | Garder une preuve d'achat | Facture (`GenererFacture`) | 1 facture par commande payée |
| Administrateur | Éviter les ventes impossibles | Stock contrôlé au panier et au paiement | 0 vente au-delà du stock |
| Trésorier / financeurs | Financer l'équipement par le merch | Catalogue géré par l'admin (`CreerProduit`), commandes tracées | 100 % des ventes facturées |
| Tous | Utiliser l'outil sur téléphone | Interface adaptée mobile | pages utilisables à 375 px |
| Tous | Pages rapides | Cache des routes, pagination | moins de 0,5 s par page |

```mermaid
flowchart LR
  O["Objectif : un club où chacun sait<br/>qui vient et quand"] --> A1[Coach]
  O --> A2[Joueur]
  O --> A3[Administrateur]
  O --> A4[Président / financeurs]
  A1 --> I1["Savoir qui vient"] --> F1["Liste des participants"]
  A1 --> I2["Mesurer l'assiduité"] --> F2["Pointage 4 statuts"]
  A2 --> I3["Répondre sans effort"] --> F3["Réponse en 2 clics"]
  A3 --> I4["Protéger les comptes"] --> F4["Limitation des tentatives"]
  A2 --> I6["Acheter le merch"] --> F6["Boutique + panier + paiement"]
  A4 --> I5["Justifier l'activité"] --> F5["Taux unique + export CSV"]
```
