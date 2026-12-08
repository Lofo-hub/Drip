# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | Lofo-hub |
| ETU 1 (numéro étudiant du membre 1) | 4071 |
| Membre 2 (nom, prénom) | Vahatra667 |
| ETU 2 (numéro étudiant du membre 2) | 4376 |
| Contexte choisi (gargote, papeterie, autre) | Gestion de vente de maillot |
| Nom du projet | Drip |
| Adresse du dépôt Git | https://github.com/Lofo-hub/Drip |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |    
|---|---|---|---|
| 1 | Organisation du binôme | À faire | En cours|
| 2 | Environnement installé | À faire | Terminé |
| 3 | Premier « Hello » avec Flight | À faire | … |
| 4 | Cahier des charges lu et note de recherche commencée | À faire | … |
| 5 | Modèle de données et base SQLite | À faire | … |
| 6 | Première entité de bout en bout (clients) | À faire | … |
| 7 | Authentification et rôles | À faire | … |
| 8 | Maquettes et retours visuels | À faire | … |
| 9 | Jalon de fin de séance | À faire | … |

---

## Étape 1 : Organisation du binôme

- [ x ] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [ x ] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites  (branches, messages de commit)

**Répartition du travail pour cette étape :** …

**Difficultés rencontrées  :** …

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.2.31)
- [x] Composer installé (version : 2.2.6)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** …

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [X] Choix de départ : ~~minimal~~ / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

…le navigateur envoie des requetes vers index.php puis il associe l url dans route.php qui mene vers les controllers associer qui appelle un repository qui va consulter la base et le controller renvoie la repoonse ou les donnes vers une view

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Voir les produits | oui | oui | oui | oui |
| S'inscrire / se connecter   | oui  | -  | -  | -  |
| CRU  clients                            | non     | oui   | oui   | oui   |
| Delete clients                                        | non        | non      | oui      | oui      |
| Commandes : voir toutes, changer le statut, annuler	                                                      | non           | non         | oui         | oui         |
| Produits et catégories : créer, modifier, supprimer                                                                                                                                                                                                                                                                                 | non           | non         | oui         | oui         |
| Tableau de bord	                                                                                                                                                                                                                                                                                                                                                | non           | non         | oui         | oui         |
| Gérer les comptes et les rôles	                                                                                                                                                                                                                                                                                                                                                                           | non           | non         | non         | oui         |
| Profil (le sien)	                                                                                                                                                                                                                                                                                                                                                                                                                 | non           | oui         | oui         | oui         |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Comment stocker un mot de passe en sécurité ? Session ou jeton : quelle différence ?| Hacher avec un algorithme lent et salé (Argon2id ou bcrypt) via password_hash() et password_verify(), jamais en clair ni avec un hachage rapide brut.La session garde l'état côté serveur avec un identifiant opaque (révocation immédiate), tandis que le jeton porte des données signées côté client sans état serveur. | OWASP Password Storage Cheat Sheet (cheatsheetseries.owasp.org) ; PHP Manual (php.net/manual/fr/function.password-hash.php). OWASP Session Management Cheat Sheet (cheatsheetseries.owasp.org) ; IETF RFC 7519 (rfc-editor.org/info/rfc7519) |
|---|---|---|
|Authentification et autorisation : quelle différence ? Où vérifier les droits ?|L'authentification vérifie l'identité (« qui êtes-vous ? »), l'autorisation contrôle les droits d'accès (« que pouvez-vous faire ? ») ; les droits se vérifient côté serveur avant chaque action sensible (contrôleur, service ou garde/middleware).|OWASP Authentication Cheat Sheet (cheatsheetseries.owasp.org) ; OWASP Authorization Cheat Sheet (cheatsheetseries.owasp.org)|
|---|---|---|
|Que désigne une route ? Comment traiter une adresse inexistante ?|Une route associe une méthode HTTP (GET, POST, etc.) et un chemin d'URL à un gestionnaire (fonction ou contrôleur) ; une adresse inexistante se traite en renvoyant un statut HTTP 404 Not Found avec une page dédiée (ex. Flight::map('notFound', ...)).|Flight PHP Docs ([docs.flightphp.com/learn/routing](https://docs.flightphp.com/learn/routing)) ; MDN HTTP 404 (developer.mozilla.org)|
|---|---|---|
|Pagination côté client ou côté serveur ? Comment trier et filtrer sans tout charger ?|La pagination côté serveur (LIMIT / OFFSET ou curseur) évite de transférer de gros volumes ; on trie et filtre en amont via des clauses SQL (WHERE, ORDER BY avec requêtes préparées et index) plutôt que de charger toute la table en mémoire.|SQLite SELECT / Query Planning (sqlite.org/lang_select.html, sqlite.org/queryplanner.html) ; MDN HTTP Pagination (developer.mozilla.org)|
|---|---|---|
|En quoi consiste le problème N+1 ? Comment réagir à un identifiant inexistant ?|Le problème N+1 survient quand 1 requête liste N éléments puis déclenche N requêtes supplémentaires (une par élément) au lieu de charger en jointure (JOIN) ou par lot (IN) ; face à un identifiant inexistant, on renvoie HTTP 404 Not Found (ou une redirection/message d'erreur explicite) sans faire planter l'application.|SQLite Query Planning (sqlite.org/queryplanner.html) ; MDN HTTP 404 (developer.mozilla.org) ; OWASP Error Handling Cheat Sheet (cheatsheetseries.owasp.org)|

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**
User , customer , categories, products,  orders , orders_lines .  
 ON DELETE RESTRICT sur les clients et les produits, avec une suppression logique (deleted_at). On ne casse donc jamais l'historique des commandes.
ON DELETE CASCADE uniquement entre orders et order_lines, car les lignes n'ont pas de sens sans leur commande.

**Difficultés rencontrées :**  Beaucoup de relation

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 8/12/2026 | 4376 |
| Pagination | [x ] | 8/12/2026 | 4376 |
| Détail | [ x] | 8/12/2026 | 4071 |
| Page 404 pour un identifiant inexistant | [ x] | 8/12/2026 | 4071 |
| Formulaire de création avec validation côté serveur | [ x] | 8/12/2026 | 4071 |
| Modification | [x ] | 8/12/2026 | 4376 |
| Suppression avec confirmation | [x ] | 8/12/2026 | 4071 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [ x] | 08/12/2026 | 4071 |
| Connexion avec mot de passe haché | [x ] | 08/12/2026 | 4071 |
| Déconnexion | [x ] | 08/12/2026 | 4376 |
| Protection des pages selon le rôle | [x ] | 08/12/2026 | 4071 |
| Contrôle des droits sur chaque route | [ x] | 08/12/2026 | 4376 |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [x] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …
Design Futuriste, sombre 

---

## Étape 9 : Jalon de fin de séance

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 07/12/2026 | 5h | etape1 a etape4 | etape5 a etape 6 | choix SQLite, config routes |
| 08/12/2026 | 4h | etape 5 a etape 8 | Partie 2 | conflit Git README, vue 404 manquante |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | Base SQLite (`schema.sql`, `seed.sql`), CRUD clients et README |
| Membre 2 | Authentification, rôles/droits, layout, suivi binôme et relecture |

---

## Bilan du binôme

**Points réussis :** Base SQLite fonctionnelle, CRUD clients complet avec  suppression logique.

**Difficultés principales du projet :** Adaptation MySQL vers SQLite (`PRAGMA foreign_keys`), conflits Git, routes et vues 404.recherche/tri/pagination,

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Routage Flight (`GET`/`POST`), validation serveur 

**Points à reprendre avec l'enseignant :** Validation des droits par rôle, intégration `Validator` et périmètre Partie 2.