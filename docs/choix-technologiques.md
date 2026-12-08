# Choix technologiques, performance et sécurité (C5)

## 1. Grille de comparaison des technologies (Cr5.1)

Notes de 1 à 5 ; poids selon l'importance pour Waylo ; sources : `docs/veille.md` (S1 à S14).

### Langage et cadre applicatif

| Critère | Poids | PHP 8.3 natif (retenu) | PHP + Laravel / Symfony | Node.js + application monopage |
|---|---|---|---|---|
| Performance (pages en moins de 0,5 s) | 3 | 5 (1 à 51 ms mesurés) | 4 | 4 |
| Sécurité (surface d'attaque, dépendances) | 3 | 5 (aucune dépendance Composer) | 3 (des dizaines de paquets tiers à surveiller, OWASP A03) | 2 |
| Interopérabilité et simplicité de lancement | 2 | 5 (un conteneur PHP) | 3 | 2 |
| Maintenabilité à une personne | 2 | 4 | 4 | 3 |
| **Score pondéré sur 5** | 10 | **4,8** | **3,5** | **2,7** |

### Base de données

| Critère | Poids | MySQL 8.4 LTS (retenu) | PostgreSQL | SQLite |
|---|---|---|---|---|
| Support à long terme | 3 | 5 (5 ans + 3 ans étendus, S3) | 5 | 4 |
| Transactions et intégrité du paiement | 3 | 5 | 5 | 4 |
| Accès concurrent (plusieurs utilisateurs) | 2 | 5 | 5 | 2 |
| Simplicité d'exploitation locale | 2 | 4 | 4 | 5 |
| **Score pondéré sur 5** | 10 | **4,8** | **4,8** | **3,7** |

MySQL et PostgreSQL sont à égalité sur la grille ; MySQL est retenu parce que l'image officielle et l'outillage sont déjà en place et que rien dans le besoin ne justifie un changement. SQLite sert uniquement aux tests.

### Style d'architecture

Voir `docs/faisabilite.md` §2 : monolithe modulaire 4,6 ; monolithe en couches 3,7 ; micro-services 2,3.

## 2. Tests de performance sur prototype (Cr5.2)

Outil : `php tools/benchmark.php [facteur]` (versionné). Il appelle le code réel de l'application (routeur, requêtes, vues) 100 fois par page, sur une base SQLite en mémoire remplie avec les données de démonstration, puis multipliées pour la montée en charge.

**Limites** : mesure en processus, sans réseau, sans serveur web, sans latence MySQL. Elle compare les pages entre elles et vérifie l'objectif de 0,5 s avec une large marge ; elle ne remplace pas un test sur le serveur réel.

### Données de démonstration (x1)

Données : 17 membres, 43 séances, 490 présences, 6 commandes (facteur x1, 100 appels par page)

| Page | Moyenne (ms) | p95 (ms) | Max (ms) | Statut HTTP |
|---|---|---|---|---|
| tableau-de-bord | 1.2 | 1.4 | 1.5 | 200 |
| calendrier | 0.9 | 1.0 | 1.1 | 200 |
| seances | 1.4 | 1.5 | 1.6 | 200 |
| mes-presences | 0.5 | 0.6 | 0.6 | 200 |
| effectif | 0.7 | 0.8 | 1.1 | 200 |
| membres | 0.2 | 0.4 | 0.5 | 200 |
| boutique | 0.1 | 0.2 | 0.3 | 200 |
| commandes | 0.1 | 0.1 | 0.2 | 200 |
| facture | 0.1 | 0.1 | 0.2 | 200 |

Plus long appel mesuré : 1.6 ms (objectif : 500 ms).

### Montée en charge (x20 : 20 fois plus de membres, séances et présences)

Données : 340 membres, 860 séances, 9800 présences, 6 commandes (facteur x20, 100 appels par page)

| Page | Moyenne (ms) | p95 (ms) | Max (ms) | Statut HTTP |
|---|---|---|---|---|
| tableau-de-bord | 8.9 | 10.5 | 12.7 | 200 |
| calendrier | 38.7 | 41.1 | 50.2 | 200 |
| seances | 32.8 | 38.6 | 44.3 | 200 |
| mes-presences | 0.2 | 0.3 | 0.3 | 200 |
| effectif | 4.4 | 4.9 | 5.7 | 200 |
| membres | 0.2 | 0.2 | 0.3 | 200 |
| boutique | 0.1 | 0.1 | 0.1 | 200 |
| commandes | 0.1 | 0.1 | 0.2 | 200 |
| facture | 0.1 | 0.1 | 0.2 | 200 |

Plus long appel mesuré : 50.2 ms (objectif : 500 ms).

**Lecture** : les pages qui lisent beaucoup de lignes (calendrier, liste des séances) restent sous 60 ms même avec 340 membres et près de 10 000 présences, soit un dixième de l'objectif. Les pages de la boutique restent sous 1 ms. Objectif **tenu avec une marge de 10 fois**.

## 3. Tests de sécurité sur prototype (Cr5.2)

Chaque risque OWASP Top 10:2025 pertinent est relié à une protection du code et à un test automatique.

| Risque (OWASP 2025) | Protection | Test automatique |
|---|---|---|
| A01 Contrôle d'accès défaillant | Rôle exigé par route ; propriétaire ou admin pour une facture | `SmokeTest` (visiteur redirigé sur les 38 routes), tests « 403 » de chaque slice réservée, « facture d'un autre : 404 » |
| A02 Mauvaise configuration | Configuration obligatoire (erreur si absente), ports liés à 127.0.0.1, erreurs sans détail technique | `ErreursTest`, `ConfigurationManquante` |
| A03 Chaîne d'approvisionnement | Aucune dépendance Composer | Absence de `composer.json` (revue) |
| A04 Défaillances cryptographiques | Mots de passe hachés (`password_hash`) | « mot de passe stocké haché », « aucun hash dans l'export » |
| A05 Injection | 94 requêtes préparées ; échappement HTML centralisé ; neutralisation des formules CSV | `CsvTest`, tests de vue |
| A07 Authentification | Blocage par paliers, réponse identique pour e-mail inconnu, CSRF | « pendant le blocage : refusé même avec le bon mot de passe », « route : compte bloqué => HTTP 429 », « POST sans jeton CSRF refusé » |
| Intégrité du paiement | Transaction unique, stock conditionné `stock >= q` | `PayerPanierTest` : refus, rupture, atomicité |

**Contraintes de budget et de temps** : coût 0 € (aucune licence, aucun service payant) ; la suite de 535 vérifications s'exécute en quelques secondes (`php tests/run.php`), ce qui permet de la lancer avant chaque fusion.
