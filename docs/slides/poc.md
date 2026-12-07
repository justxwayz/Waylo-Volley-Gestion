# Slide 6 - POC / spikes (simulés)

Les POC ci-dessous sont des comparaisons simulées : le but est de montrer la démarche, pas des mesures.

## Limitation des tentatives de connexion (sécurité)
| Solution | Principe | Pour | Contre | Verdict |
|---|---|---|---|---|
| A. Compteur en session | compteur dans la session PHP | trivial | contournable en effaçant le cookie | rejetée |
| B. Table SQL par e-mail | `tentative_connexion` + paliers | persistant, testable, sans service externe | une écriture par échec | **retenue** |
| C. Redis | compteur avec expiration | rapide | nouveau service à héberger | rejetée (hors périmètre local) |
| D. Captcha tiers | défi après N échecs | efficace contre les robots | dépendance externe, vie privée | rejetée |

## Exports CSV (sécurité)
| Solution | Verdict |
|---|---|
| Écrire les valeurs telles quelles | rejetée : `=CMD()` exécutable dans Excel |
| Préfixer par `'` toute cellule commençant par `= + - @` | **retenue** (`Shared/Csv`, testée) |
| Générer du XLSX avec une bibliothèque | rejetée : dépendance pour un besoin simple |

## Rapidité (performance)
| Solution | Verdict |
|---|---|
| Aucune optimisation | rejetée : toutes les slices chargées à chaque requête |
| Cache de l'index des routes | **retenue** (déjà en place) |
| Cache applicatif des statistiques | à étudier si le volume dépasse 10 000 présences |

## Lancement local (infra)
Docker Compose avec ports liés à `127.0.0.1` (retenu) ; alternative : serveur PHP intégré sans MySQL (rejetée : base différente de la cible).
