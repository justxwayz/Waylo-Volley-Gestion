# Slide 4 - Livrables par besoin

| Besoin client | Livrable (réponse technique) | Slice(s) |
|---|---|---|
| Savoir qui vient | Page participants : répondants, non-répondants | `VoirListeParticipants` |
| Mesurer l'assiduité | Pointage 4 statuts, bouton « Tous présents » | `PointerPresenceReelle` |
| Répondre sans effort | Boutons de réponse, modifiable jusqu'à 2 h avant | `RepondrePresence` |
| Ne pas rater une séance | Calendrier en grille, fiche rapide, tableau de bord | `VoirCalendrier`, `VoirTableauDeBord` |
| Planifier une saison | Génération de séances (120 max, sans doublon) | `CreerSeanceRecurrente` |
| Éviter les erreurs | Annulation par marquage, désactivation de membre | `AnnulerSeance`, `DesactiverMembre` |
| Protéger les comptes | Limitation des tentatives par e-mail, paliers 1 min / 5 min | `Connexion` |
| Justifier l'activité | Statistiques centralisées + exports CSV anti-injection | `Shared/Statistiques`, `Exporter*` |
| Gérer les membres | Ajout, liste, réinitialisation de mot de passe | `AjouterMembre`, `ListerMembres`, `ReinitialiserMotDePasse` |
| Événements | Création, inscription avant date limite | `CreerEvenement`, `InscrireEvenement` |
| Acheter le merch | Vitrine, panier, paiement simulé | `ListerProduits`, `AjouterAuPanier`, `VoirPanier`, `PayerPanier` |
| Garder une preuve d'achat | Facture numérotée | `GenererFacture` |
| Alimenter la boutique | Création de produits (admin) | `CreerProduit` |
| Retrouver ses achats | Historique des commandes | `VoirMesCommandes` |
