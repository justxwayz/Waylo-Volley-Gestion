# Slide 7 - Le livrable risqué : limitation des tentatives de connexion

**Critère technique : sécurité.**

## Exigences
1. 5 échecs consécutifs sur une adresse e-mail → blocage.
2. Avertissement dès le 3e échec (« il vous reste 2 tentatives »).
3. Paliers : 1 minute, puis 5 minutes.
4. Même comportement pour une adresse inconnue : on ne révèle pas quels comptes existent.
5. Un administrateur peut débloquer en réinitialisant le mot de passe.
6. Mot de passe haché ; identifiant de session régénéré à la connexion.

## Décision
Table SQL `tentative_connexion` (POC B, voir slide 6) : persistante, testable sans service externe, cohérente avec l'architecture (une slice `Connexion` et sa classe `LimiteTentatives`).

## Preuve
```text
Features/Connexion/LimiteTentatives.php   96 lignes
Features/Connexion/ConnexionTest.php      tests : avertissement dès le 3e échec, paliers 1 et 5 minutes, adresse inconnue, remise à zéro
php tests/run.php                          399 OK, 0 en échec
```

## Critères d'acceptation
| Critère | Vérifié par |
|---|---|
| 5e échec → compte bloqué, message avec durée | test `Connexion` |
| Adresse inconnue : même message | test `Connexion` |
| Déblocage par réinitialisation | test `ReinitialiserMotDePasse` |
| Aucun mot de passe en clair en base ni en export | test `ExporterMembres` |

## Risques restants
Attaque distribuée sur plusieurs adresses (non couverte en v1) ; verrouillage volontaire d'un compte par un tiers (limité à 5 minutes).
