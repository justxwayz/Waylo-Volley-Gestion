# Contextes métier (bounded contexts) et langage de Waylo

Chaque contexte est un **module** (`Modules/<Contexte>/`) : ses slices parlent le même langage, il possède ses tables et expose, si besoin, une interface publique `Api/`. `tests/ArchitectureTest.php` vérifie les frontières.

## Carte des contextes

| Contexte | Slices | Tables possédées | Interface publique | Langage (termes utilisés dans le code) |
|---|---|---|---|---|
| **Identité** | Connexion, Deconnexion, ModifierMonProfil, AjouterMembre, DesactiverMembre, ListerMembres, ReinitialiserMotDePasse, ExporterMembres | `membre`, `tentative_connexion` | `MembreApi` | membre, rôle (membre/coach/admin), poste, numéro de maillot, compte actif/désactivé, blocage |
| **Planning** | CreerSeance, ModifierSeance, AnnulerSeance, CreerSeanceRecurrente, ListerSeances, VoirCalendrier, VoirDetailSeance | `seance` | - | séance, type, entraîneur, annulée, commencée, récurrence |
| **Présences** | RepondrePresence, PointerPresenceReelle, VoirListeParticipants, VoirMesPresences, ExporterPresences | `presence` | - | réponse, pointage, présent / en retard / absent / excusé, taux de présence |
| **Événements** | ListerEvenements, VoirDetailEvenement, CreerEvenement, AnnulerEvenement, InscrireEvenement, ExporterInscritsEvenement | `evenement`, `inscription_evenement` | - | événement, inscription, date limite |
| **Pilotage** | VoirTableauDeBord, VoirEffectif, VoirFicheJoueur | aucune (lecture) | - | effectif, prochaine séance, taux du club |
| **Catalogue** | CreerProduit, ListerProduits | `produit` | `CatalogueApi` | produit, catégorie (maillot, vêtement, équipement, goodies), prix, stock, rupture |
| **Commande** | AjouterAuPanier, VoirPanier, RetirerDuPanier, VoirMesCommandes | `panier_ligne`, `commande`, `commande_ligne` | `CommandeApi` | panier, ligne, commande (en attente, payée, annulée), total |
| **Paiement** | PayerPanier | `paiement` | - | paiement (accepté, refusé), prestataire, référence |
| **Facturation** | GenererFacture | `facture` | `FacturationApi` | facture, numéro, émission |

## Relations entre les contextes de la boutique

```mermaid
flowchart LR
  Paiement -- "lignesPanier, creerCommande, changerStatut" --> Commande
  Paiement -- "retirerStock" --> Catalogue
  Paiement -- "emettre" --> Facturation
  Commande -- "produit" --> Catalogue
  Facturation -- "commande" --> Commande
  Facturation -- "nom" --> Identite
```

La boutique ne dépend du club que par `MembreApi::nom()`. Elle peut donc être extraite en service sans toucher aux autres modules.

## Langage et règles
1. Le langage du club est celui du code : `PointerPresenceReelle`, `AnnulerSeance`, `PayerPanier`, `GenererFacture`.
2. « Annuler » marque, ne supprime jamais ; une commande annulée reste tracée.
3. L'argent est en **centimes entiers** (`Prix`), jamais en flottants. Le prix d'une commande est **figé** : changer le catalogue ne modifie ni une commande ni une facture.
4. Les chiffres de présence ont une seule définition (`Shared/Statistiques`).
5. Un module ne connaît d'un autre que son `Api/` ; dans la boutique, un module ne lit que ses propres tables (test).
6. Le paiement passe par l'interface `PrestatairePaiement` : aujourd'hui `PrestataireSimule`, remplaçable sans toucher la slice.

## Écart connu
Les 5 modules du club lisent encore des tables communes (jointures `seance`, `membre`, `presence`). Les durcir est la direction B du TP1 (1 à 2 jours, estimé).
