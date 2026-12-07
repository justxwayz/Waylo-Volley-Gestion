# Contextes métier (bounded contexts) et langage de Waylo

Chaque contexte regroupe des slices qui parlent le même langage et possèdent les mêmes tables. Le test `tests/ArchitectureTest.php` oblige chaque slice à appartenir à un contexte et interdit qu'une slice en utilise une autre.

| Contexte | Slices | Tables possédées | Langage (termes à utiliser dans le code) |
|---|---|---|---|
| **Identité** | Connexion, Deconnexion, ModifierMonProfil, AjouterMembre, DesactiverMembre, ListerMembres, ReinitialiserMotDePasse, ExporterMembres | `membre`, `tentative_connexion` | membre, rôle (membre/coach/admin), poste, numéro de maillot, compte actif/désactivé, blocage de connexion |
| **Planning** | CreerSeance, ModifierSeance, AnnulerSeance, CreerSeanceRecurrente, ListerSeances, VoirCalendrier, VoirDetailSeance | `seance` | séance, type (technique, physique, jeu, match), entraîneur, annulée, commencée, récurrence, saison |
| **Présences** | RepondrePresence, PointerPresenceReelle, VoirListeParticipants, VoirMesPresences, ExporterPresences | `presence` | réponse (présent, peut-être, absent), pointage, présent, en retard, absent, excusé, taux de présence |
| **Événements** | ListerEvenements, VoirDetailEvenement, CreerEvenement, AnnulerEvenement, InscrireEvenement, ExporterInscritsEvenement | `evenement`, `inscription_evenement` | événement (tournoi, match, soirée), inscription, date limite |
| **Pilotage** | VoirTableauDeBord, VoirEffectif, VoirFicheJoueur | aucune (lecture seule) | effectif, prochaine séance, taux du club |

## Règles
1. Le langage du club est celui du code : `PointerPresenceReelle`, `AnnulerSeance`, `Excuse`. Pas de `update`/`delete` génériques dans les noms de slices.
2. « Annuler » marque, ne supprime jamais ; « désactiver » ne supprime jamais un membre.
3. Les chiffres de présence ont une seule définition (`Shared/Statistiques`) : taux = (présent + retard) / (présent + retard + absent), excusés exclus.
4. Une slice ne dépend que de `Shared/`. Le contexte est une catégorie de rangement vérifiée par test ; le passage à des modules avec interfaces publiques est décrit dans `TP1-analyse-architecture.md` §6.

## Relations entre contextes
- Présences ← Planning (une présence appartient à une séance) et ← Identité (à un membre).
- Événements ← Identité (inscrit = membre).
- Pilotage lit Planning, Présences, Événements, Identité.
