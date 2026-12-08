# Analyse des besoins — interviews, enquête et traçabilité (C2)

> **Statut des sources : simulées pour l'exercice.** Les interviews et l'enquête ci-dessous sont des comptes rendus **rédigés pour la mise en situation** ; aucune personne réelle n'a été interrogée. Ils servent à démontrer la méthode (guide d'entretien, questionnaire, consolidation, traçabilité). En conditions réelles, on remplace les réponses par celles des personnes interrogées sans changer la structure.

## 1. Méthode

| Source | Population | Outil | Volume |
|---|---|---|---|
| S-A Atelier d'impact mapping | Bureau, coach, 2 joueurs | Atelier de 2 h, tableau acteur → impact → action | 1 atelier, 14 lignes (`docs/slides/impact-mapping.md`) |
| S-B Interviews semi-directifs | Coach, joueur, administrateur, président, trésorier | Guide de 6 questions, 20 minutes | 5 interviews |
| S-C Enquête en ligne | Membres du club | 8 questions, dont 2 ouvertes | 14 réponses sur 14 membres (100 %) |

Guide d'entretien : 1) Comment gérez-vous aujourd'hui les présences ? 2) Qu'est-ce qui vous fait perdre du temps ? 3) Quelle information vous manque ? 4) Qu'attendez-vous d'une boutique du club ? 5) Quelles craintes (données, paiement) ? 6) Qu'est-ce qui rendrait l'outil indispensable ?

## 2. Comptes rendus d'interviews (simulés)

| Réf. | Personne | Points clés exprimés |
|---|---|---|
| I1 | Coach | « Je ne sais jamais qui vient avant d'arriver. » Veut la liste des répondants, pointer en moins d'une minute, savoir qui est en retard. |
| I2 | Joueur | Veut répondre en deux clics depuis le téléphone, voir le calendrier du mois, retrouver son historique de présences. |
| I3 | Administrateur | Veut créer une saison entière sans ressaisie, ne rien perdre en cas d'erreur, retrouver qui est actif, garder des comptes sûrs. |
| I4 | Président | Veut un taux de présence unique et fiable pour la mairie et les sponsors ; veut vendre des maillots pour financer l'équipement. |
| I5 | Trésorier | Veut des ventes tracées, une facture par achat, aucun stock vendu en double, aucune donnée bancaire conservée. |

## 3. Résultats de l'enquête (simulés, 14 réponses)

| Question | Résultat |
|---|---|
| Répondre depuis le téléphone est important | 13 sur 14 (93 %) |
| Savoir qui vient avant la séance | 14 sur 14 (100 %) |
| Voir le calendrier du mois | 12 sur 14 (86 %) |
| Acheter maillots et goodies sur le site | 11 sur 14 (79 %) |
| Recevoir une notification par e-mail ou SMS | 9 sur 14 (64 %) |
| Choisir une taille ou une variante | 8 sur 14 (57 %) |
| Question ouverte : ce qui manque le plus | « un seul endroit », « voir mon historique », « payer sans souci » |

## 4. Besoins consolidés et traçabilité

Chaque besoin est relié à ses sources ; la colonne « Traité » indique la décision en v1 (voir `docs/slides/priorisation.md`).

| Réf. | Besoin | Sources | Objectif métier (impact mapping) | Livrable | Traité en v1 |
|---|---|---|---|---|---|
| B01 | Connaître les répondants d'une séance | I1, S-C, S-A | Savoir qui vient | `VoirListeParticipants` | Oui |
| B02 | Pointer la présence réelle en moins d'une minute | I1, S-A | Mesurer l'assiduité | `PointerPresenceReelle` | Oui |
| B03 | Répondre à une séance en deux clics | I2, S-C, S-A | Répondre sans effort | `RepondrePresence` | Oui |
| B04 | Voir le calendrier du mois et la prochaine séance | I2, S-C, S-A | Ne pas rater une séance | `VoirCalendrier`, tableau de bord | Oui |
| B05 | Consulter son historique de présences | I2, S-C | Garder une trace | `VoirMesPresences` | Oui |
| B06 | Créer une saison sans ressaisie | I3, S-A | Planifier sans ressaisie | `CreerSeanceRecurrente` | Oui |
| B07 | Annuler ou désactiver sans rien perdre | I3, S-A | Éviter les erreurs | `AnnulerSeance`, `DesactiverMembre` | Oui |
| B08 | Protéger les comptes | I3, I5, S-A | Protéger les comptes | `Connexion` (blocage) | Oui |
| B09 | Gérer les membres et leurs rôles | I3 | Gérer l'effectif | `AjouterMembre`, `ListerMembres` | Oui |
| B10 | Chiffres de présence uniques et exportables | I4, S-A | Justifier l'activité | `Shared/Statistiques`, exports | Oui |
| B11 | Gérer les événements et inscriptions | I4, I3 | Animer le club | `CreerEvenement`, `InscrireEvenement` | Oui |
| B12 | Acheter maillots, vêtements, goodies sur le site | I4, S-C, S-A | Acheter l'équipement | Boutique, panier | Oui |
| B13 | Payer sans conserver de donnée bancaire | I5, S-C | Paiement sûr | `PayerPanier` (simulé) | Oui (simulé) |
| B14 | Une facture par achat | I5, I4 | Preuve d'achat | `GenererFacture` | Oui |
| B15 | Aucune vente au-delà du stock | I5 | Éviter les ventes impossibles | Contrôle du stock | Oui |
| B16 | Alimenter le catalogue | I4, I5 | Financer par le merch | `CreerProduit` | Oui |
| B17 | Notifications e-mail ou SMS | S-C | — | — | Écarté : service externe |
| B18 | Choix de la taille ou de la variante | S-C | — | — | Écarté : un produit = une référence |

## 5. Indicateurs de couverture

| Indicateur | Calcul | Résultat | Cible |
|---|---|---|---|
| Besoins exprimés retrouvés dans les livrables | 16 traités / 18 exprimés | **89 %** | au moins 80 % |
| Sources exploitées | 3 sources sur 3 citées dans la matrice | **100 %** | 100 % |
| Besoins écartés justifiés | 2 sur 2 (B17, B18) | **100 %** | 100 % |
| Objectifs métier couverts par un livrable | 14 objectifs d'impact mapping sur 14 | **100 %** | 100 % |
| Besoins sans source | 0 sur 18 | **0** | 0 |

## 6. Limites
Les données de §2 et §3 sont fictives : l'indicateur de 89 % démontre la méthode, pas une mesure réelle. À remplacer par les vrais entretiens avant une présentation devant un jury qui exigerait des sources authentiques.
