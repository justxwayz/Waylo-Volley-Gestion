# Veille technologique, normative et législative — Waylo Volley

> Couvre la compétence **C1** du BC01 (critères Cr1.1 à Cr1.5).
> Dernière mise à jour : 8 décembre 2026. Toutes les sources ci-dessous ont été consultées à cette date.

## 1. Objectif et périmètre

Waylo Volley est une application de gestion de club (membres, séances, présences, boutique) en PHP 8.3 / MySQL 8.4, architecturée en monolithe modulaire. La veille répond à trois questions :

| Axe | Question posée | Exemple de décision que la veille éclaire |
|---|---|---|
| Technologique | Les versions et pratiques que nous utilisons sont-elles toujours supportées et recommandées ? | Rester sur PHP 8.3 ou migrer ? Monolithe modulaire ou micro-services ? |
| Normative | Quels standards de qualité et de sécurité appliquer ? | Quelles menaces tester en priorité ? Quel style de code ? |
| Législative | Quelles obligations pèsent sur les données des membres et sur la boutique ? | Que stocker, que facturer, comment payer ? |

## 2. Outil de collecte et méthode (Cr1.4)

| Élément | Mise en place |
|---|---|
| Journal de veille | Section 7 de ce document : une ligne par information retenue (date, source, fait, décision). Versionné dans Git, donc daté et traçable. |
| Surveillance des versions | Sur GitHub, « Watch → Releases » sur `php/php-src` ; page [Supported Versions](https://www.php.net/supported-versions.php) de php.net relue chaque trimestre ; notes de version MySQL. |
| Surveillance normative | Page OWASP Top 10 et blog de l'OWASP ; page « Mentions obligatoires sur une facture » de Service-Public relue à chaque évolution annoncée. |
| Surveillance législative | Lettre d'information de la CNIL et rubrique « Développeur » de son site. |
| Rythme | Revue mensuelle de 30 minutes ; revue immédiate en cas d'alerte de sécurité. |
| Abonnements | Méthode **simulée pour l'exercice** : voir §2 bis. |

### 2 bis. Abonnements aux sources (méthode simulée)

> **Statut : simulation.** Les abonnements ci-dessous décrivent la méthode qu'appliquerait le club ; aucun compte n'a été réellement configuré dans le cadre de ce dossier, et aucune capture d'écran n'est fournie. En conditions réelles, il suffit de les activer un par un.

| Source suivie | Mode d'abonnement | Fréquence de lecture | Responsable | Déclencheur d'action |
|---|---|---|---|---|
| php.net (versions, sécurité) | GitHub « Watch → Releases » sur `php/php-src` | À chaque publication | Développeur | Version corrective de sécurité : mise à jour sous 7 jours |
| MySQL (notes de version) | Page de notes de version 8.4, relue | Mensuelle | Développeur | Fin de support annoncée : planifier la migration |
| OWASP | Lettre d'information et page Top 10 | Trimestrielle | Développeur | Nouvelle édition : revoir la matrice de risques |
| CNIL | Lettre d'information « professionnels » | Mensuelle | Président du club | Nouvelle recommandation : mettre à jour le registre de traitements |
| Service-Public (facturation) | Page « Mentions obligatoires sur une facture », relue | À chaque échéance annoncée (1er sept. 2026 et 1er sept. 2027) | Trésorier | Nouvelle mention : adapter le modèle de facture |
| Blogs d'architecture (Fowler, Bogard, Shopify Engineering) | Flux RSS dans un agrégateur | Mensuelle | Développeur | Retour d'expérience pertinent : l'ajouter au journal (§7) |

Chaque lecture produit, au besoin, une ligne dans le journal (§7), ce qui rend la veille traçable sans outil externe.

## 3. Grille de fiabilité (Cr1.3)

Chaque source reçoit une note sur 5 : **nature** (officielle ou normative = 2, éditeur / auteur de référence = 1,5, presse ou blog technique = 1) + **fraîcheur** (moins de 2 ans = 1, sinon 0,5) + **recoupement** par une seconde source indépendante (1 si oui, 0 sinon) + **vérifiabilité** (1 si les affirmations sont datées et sourcées, 0,5 sinon).

## 4. Registre des sources

Langue : **FR** français, **EN** anglais. Note = grille du §3.

| # | Source | Axe | Langue | Nature | Date / version | Note |
|---|---|---|---|---|---|---|
| S1 | [php.net — Supported Versions](https://www.php.net/supported-versions.php) | Techno | EN | Officielle | Page vivante, consultée 08/12/2026 | 4,5 |
| S2 | [php.net — Release PHP 8.4](https://www.php.net/releases/8.4/en.php) | Techno | EN | Officielle | PHP 8.4 (nov. 2024) | 4,5 |
| S3 | [MySQL 8.4 Reference Manual — Releases: Innovation and LTS](https://dev.mysql.com/doc/refman/8.4/en/mysql-releases.html) | Techno | EN | Éditeur (Oracle) | MySQL 8.4 LTS, 8.4.0 du 30/04/2024 | 4,5 |
| S4 | [Martin Fowler — MonolithFirst](https://martinfowler.com/bliki/MonolithFirst.html) et [MicroservicePremium](https://martinfowler.com/bliki/MicroservicePremium.html) | Techno | EN | Auteur de référence | 2015 | 4 |
| S5 | [Jimmy Bogard — Vertical Slice Architecture](https://jimmybogard.com/vertical-slice-architecture/) | Techno | EN | Auteur de référence (créateur du terme, 2018) | 2018 | 4 |
| S6 | [Shopify Engineering — Deconstructing the Monolith](https://shopify.engineering/deconstructing-monolith-designing-software-maximizes-developer-productivity), relayé par [InfoQ](https://www.infoq.com/news/2019/07/shopify-modular-monolith) | Techno | EN | Retour d'expérience industriel + presse tech | 2019 | 4 |
| S7 | [c4model.com — The C4 model](https://c4model.com/) (Simon Brown) | Techno | EN | Auteur de référence | Site vivant ; livre O'Reilly 2026 | 4 |
| S8 | [PHP-FIG — PSR-12 Extended Coding Style](https://www.php-fig.org/psr/psr-12/) et [PER Coding Style](https://www.php-fig.org/per/coding-style) | Normatif | EN | Standard communautaire | PSR-12 accepté en 2019 | 4 |
| S9 | [OWASP Top 10:2025](https://owasp.org/Top10/2025/) | Normatif | EN | Standard de référence | Édition 2025 | 5 |
| S10 | [ISO/IEC 25010:2023 — modèle de qualité produit](https://www.iso.org/standard/78176.html) | Normatif | EN | Norme internationale | 2e édition, nov. 2023 | 5 |
| S11 | [CNIL — Guide RGPD du développeur](https://www.cnil.fr/fr/guide-rgpd-du-developpeur) | Légal | FR | Autorité officielle | Version 2021, mise à jour janv. 2025 | 5 |
| S12 | [CNIL — Sécurité : encadrer les développements informatiques](https://cnil.fr/fr/securite-encadrer-les-developpements-informatiques) | Légal | FR | Autorité officielle | 14/03/2024 | 5 |
| S13 | [Service-Public Entreprendre — Mentions obligatoires sur une facture](https://entreprendre.service-public.gouv.fr/vosdroits/F31808) | Légal | FR | Administration | Vérifiée le 11/08/2026 | 5 |
| S14 | [Stripe — Integration security guide (PCI DSS)](https://docs.stripe.com/security/guide) | Légal / Techno | EN | Éditeur de paiement | PCI DSS v4.0 en vigueur depuis le 31/03/2024 | 4 |

Répartition : 11 sources en anglais sur 14, 3 en français ; 7 sources officielles ou normatives. Les sources des familles « auteur de référence » et « retour d'expérience » sont recoupées entre elles (Fowler ↔ Shopify, Bogard ↔ C4/Fowler) ; les sources officielles sont recoupées avec une seconde page de l'organisme ou avec une source tierce (voir fiches).

## 5. Fiches de lecture — reformulation en français des sources anglaises (Cr1.2)

**S1/S2 — PHP.** Chaque branche de PHP reçoit des corrections de bogues et de sécurité pendant deux ans, puis des corrections de sécurité critiques seules pendant deux ans de plus, avant sa fin de vie. PHP 8.4 apporte notamment les « property hooks », la visibilité asymétrique et une nouvelle API DOM compatible HTML5. *Recoupement : tableau de versions de php.watch.* *Terme anglais retenu : « end of life » = fin de vie, plus aucune correction.*

**S3 — MySQL.** Depuis 2024, MySQL propose deux voies : des versions « Innovation » courtes et des versions « LTS » (support long terme). La 8.4 est une LTS ; elle suit la politique Oracle de cinq ans de support premier niveau puis trois ans de support étendu, sans retrait de fonctionnalité en cours de série. *Recoupement : annonce du blog Oracle et analyse de Percona.*

**S4 — Fowler.** Les systèmes à micro-services réussis ont presque tous commencé comme un monolithe devenu trop gros. Les micro-services imposent une « prime » (« microservice premium ») : coût d'exploitation, supervision, cohérence des données, qui ralentit une équipe tant que le système n'est pas assez complexe pour la justifier. *Recoupement : InfoQ (2015), SD Times, guide Shopify.*

**S5 — Bogard.** Plutôt que de découper par couches techniques, on découpe par fonctionnalité : on minimise le couplage entre fonctionnalités et on le maximise à l'intérieur de chacune. *Recoupement : présentations NDC, article de Milan Jovanović, NDepend.*

**S6 — Shopify.** Plutôt que de passer aux micro-services, Shopify a gardé un seul code déployé en un seul bloc, mais avec des frontières de composants explicites et vérifiées. Le retour d'expérience note un gain de conscience de conception chez les développeurs. *Recoupement : InfoQ, podcast Sourcegraph avec l'une des responsables.*

**S7 — C4.** Quatre niveaux de schémas — contexte, conteneurs, composants, code — pour documenter une architecture sans se perdre dans un seul diagramme illisible. *Recoupement : InfoQ, Wikipedia.*

**S9 — OWASP Top 10:2025.** Liste de consensus des risques majeurs des applications web. En 2025 : le contrôle d'accès défaillant reste premier, la mauvaise configuration de sécurité passe à la deuxième place, la chaîne d'approvisionnement logicielle entre à la troisième, et une nouvelle catégorie traite de la mauvaise gestion des conditions exceptionnelles. *Recoupement : Invicti, Qualys, Outpost24.*

**S10 — ISO/IEC 25010:2023.** Modèle de qualité logicielle servant de vocabulaire commun : adéquation fonctionnelle, performance, compatibilité, utilisabilité, fiabilité, sécurité, maintenabilité, portabilité (la version 2023 reste dans ce cadre en l'élargissant). *Recoupement : article de synthèse arXiv.*

**S14 — Stripe / PCI DSS.** Quiconque traite, transmet ou stocke des données de carte doit respecter PCI DSS ; manipuler directement les numéros de carte peut imposer plus de 300 contrôles. Utiliser une intégration où les données de carte vont directement chez le prestataire, sans passer par nos serveurs, réduit fortement cette charge. *Recoupement : guide PCI de Stripe et rappel du PCI Security Standards Council cité dans la page.*

## 6. Synthèse : ce que la veille change pour Waylo (Cr1.5)

| # | Constat issu de la veille | Source | Décision / action pour Waylo | Statut |
|---|---|---|---|---|
| D1 | Les micro-services imposent une prime d'exploitation ; l'expérience industrielle recommande de partir d'un monolithe. | S4, S6 | Monolithe modulaire retenu (TP1). Les frontières sont vérifiées par `tests/ArchitectureTest.php`, comme Shopify le fait avec ses outils de vérification de composants. | Appliqué |
| D2 | Le découpage par fonctionnalité réduit le couplage entre fonctionnalités. | S5 | Une tranche par fonctionnalité (`Route`, `Handler`, `View`, `Test`), 37 tranches. | Appliqué |
| D3 | PHP 8.3 ne reçoit plus que des correctifs de sécurité ; PHP 8.4 est la branche en support actif jusqu'au 31/12/2026. Les dates exactes sont à relire sur S1. | S1, S2 | Version testée en local : PHP 8.3.6. Planifier la migration vers 8.4 (ou plus récent) et l'ajouter au backlog. | Écart identifié |
| D4 | MySQL 8.4 est une LTS avec huit ans de support. | S3 | Choix de MySQL 8.4 confirmé ; pas de migration nécessaire avant plusieurs années. | Appliqué |
| D5 | Le contrôle d'accès défaillant est le risque n°1 (OWASP). | S9 | Rôles vérifiés par route ; tests de non-régression par rôle (admin / coach / membre) dans le plan de test. | Appliqué, à tester explicitement |
| D6 | Injections et XSS restent des risques majeurs. | S9 | 94 requêtes préparées dans `Modules/` et `Shared/` ; les rares `query()` bruts n'ont aucune entrée utilisateur ; échappement HTML centralisé dans `Shared/Html.php`. | Appliqué |
| D7 | Les mots de passe doivent être hachés ; protection contre le CSRF. | S9, S11 | `password_hash` / `password_verify` utilisés ; jeton CSRF dans `Shared/Session.php`. | Appliqué |
| D8 | La chaîne d'approvisionnement logicielle est une catégorie OWASP à part entière. | S9 | Aucune dépendance Composer : superficie d'attaque réduite. Les images Docker (PHP, MySQL) sont la seule dépendance à surveiller. | Appliqué |
| D9 | PSR-12 est le standard de style PHP ; PHP-FIG publie un PER qui le prolonge. | S8 | Le code suit le style PSR-12 ; **aucun fichier ne déclare `strict_types`**. Ajouter `declare(strict_types=1);` partout et un contrôle de style automatique. | Écart identifié |
| D10 | La CNIL demande des jeux de données fictifs pour le développement et des mesures contre l'injection. | S11, S12 | Jeu de démonstration entièrement fictif (`db/demo/DonneesDemo.php`). Préciser dans le dossier : quelles données personnelles (nom, e-mail, rôle), durée de conservation, droit d'accès. | Partiellement appliqué |
| D11 | Une facture doit porter un numéro unique, chronologique et continu ; la facturation électronique devient obligatoire par étapes à partir du 1er septembre 2026, avec de nouvelles mentions. | S13 | Numérotation par séquence annuelle continue (une commande annulée ne consomme aucun numéro). Mentions figées à l'émission : date, lieu, banque débitée, débiteur, mention de non-assujettissement à la TVA, tampon du club. Facture générée automatiquement au paiement. La facturation électronique reste hors périmètre. | Appliqué |
| D12 | Les données de carte ne doivent pas transiter par nos serveurs ; PCI DSS impose de lourds contrôles sinon. | S14 | Paiement **simulé** derrière une interface (`PrestatairePaiement`) : aucune donnée de carte stockée. En production : intégration hébergée chez un prestataire, sans toucher à `PayerPanier`. | Appliqué (simulé) |
| D13 | Le modèle C4 structure la documentation d'architecture. | S7 | Schémas du dossier de conception organisés en contexte / conteneurs / composants. | À faire |
| D14 | La norme ISO 25010 donne le vocabulaire des exigences non fonctionnelles. | S10 | Les critères non fonctionnels (sécurité, performance, maintenabilité) du dossier sont nommés selon ses caractéristiques. | À faire |

Bilan : 1 écart de conformité (D9 `strict_types`) et 1 évolution (D3 version de PHP) restent à traiter ; l'écart D11 sur la numérotation et les mentions des factures est corrigé.

## 7. Journal de veille

| Date | Source | Information retenue | Suite donnée |
|---|---|---|---|
| 08/12/2026 | S1, S2 | Politique de support PHP : 2 ans actif + 2 ans sécurité ; PHP 8.4 en support actif jusqu'au 31/12/2026. | D3 au backlog |
| 08/12/2026 | S3 | MySQL 8.4 est une LTS (5 ans premier niveau + 3 ans étendu). | D4 : choix confirmé |
| 08/12/2026 | S9 | OWASP Top 10:2025 publié ; deux catégories nouvelles (chaîne d'approvisionnement, conditions exceptionnelles). | D5 à D8 |
| 08/12/2026 | S13 | Facturation électronique obligatoire par étapes à partir du 01/09/2026 ; nouvelles mentions obligatoires. | D11 : corrigé le jour même (séquence continue, mentions, tampon) |
| 08/12/2026 | S11, S12 | Guide RGPD du développeur de la CNIL mis à jour en janvier 2025 ; recommandation de jeux de données fictifs. | D10 |
| 08/12/2026 | S14 | PCI DSS v4.0 remplace la v3.2.1 depuis le 31/03/2024. | D12 |

## 8. Limites et reste à faire

- **Abonnements** : méthode simulée (§2 bis), non configurée réellement ; à activer en conditions réelles.
- **Dates précises de support de PHP 8.3** : à relire sur la page S1 le jour de la remise (la page se met à jour).
- **Mentions de facture** : le modèle affiche la non-application de la TVA pour une association non assujettie ; ce point et l'identité de l'émetteur (club fictif) sont à valider auprès du trésorier avant tout usage réel.
- **Veille continue** : ce document est une première passe ; le journal doit être alimenté chaque mois.
