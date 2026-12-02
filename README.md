# Mini-CMS

## Description

Mini-CMS est une application web et une API REST construite avec **Laravel 13**. Le projet combine un site public de consultation d'articles, un back-office de gestion réservé aux auteurs et administrateurs, ainsi qu'une API JSON protégée par **Laravel Sanctum**.

## Fonctionnalités

- **Site public** : accueil, liste paginée des articles publiés, filtrage par catégorie, par tag et par année d'archive, affichage détaillé d'un article avec articles associés.
- **Authentification web** : inscription, connexion et déconnexion manuelles (`/inscription`, `/connexion`, `/deconnexion`) avec gestion des rôles `author` et `admin`.
- **Autorisations et back-office** : gestion de ses articles (`/mes-articles`, publication/dépublication, création, édition, suppression encadrées par `PostPolicy`), gestion des catégories et des tags par les administrateurs (`/admin/categories`, `/admin/tags` via Gates et middleware `admin`), et gestion des rôles utilisateurs (`/admin/utilisateurs`).
- **API REST JSON** :
  - Consultation des articles publiés (`GET /api/posts` avec pagination `?per_page=`, filtres `?category=` et `?tag=`), détail d'un article (`GET /api/posts/{post}`), liste et détail des catégories (`/api/categories`) et des tags (`/api/tags`) avec compteur `posts_count` d'articles publiés.
  - Authentification par jetons Sanctum (`POST /api/login`, `GET /api/user`, `POST /api/logout`).
  - Création, modification et suppression d'articles (`POST`, `PUT/PATCH`, `DELETE /api/posts`) réutilisant les mêmes Form Requests et la même `PostPolicy` que le site web.
  - Collection Postman exportée sans secret dans `docs/postman/mini-cms.postman_collection.json`.
- **Qualité et tests** : suite de tests automatisés **Pest** couvrant le site, les autorisations et l'API (`ApiReadTest`, `ApiWriteTest`, `TagApiTest`), et détection stricte des requêtes N+1 via `Model::preventLazyLoading(! app()->isProduction())`.

## Installation

### Bash

```bash
git clone https://github.com/derbelnzr-dot/Derbel-Nizar.git mini-cms
cd mini-cms
composer install
npm install
npm run build
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
composer run dev
```

### PowerShell

```powershell
git clone https://github.com/derbelnzr-dot/Derbel-Nizar.git mini-cms
cd mini-cms
composer install
npm install
npm run build
copy .env.example .env
New-Item -ItemType File -Force database\database.sqlite
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
composer run dev
```

> Remarque : `npm run build` doit être exécuté avant `php artisan test` afin que les vues utilisant `@vite` disposent des assets compilés. La commande `php artisan migrate:fresh --seed` réinitialise la base SQLite et la remplit avec les données de démonstration.

## Comptes de test

Le seeder (`DatabaseSeeder`) crée les comptes suivants (mot de passe identique pour tous : `password`) :

| Rôle | Nom | E-mail | Mot de passe |
|---|---|---|---|
| `admin` | Test User | `test@example.com` | `password` |
| `author` | 2 comptes générés aléatoirement | Générés par `UserFactory` | `password` |

Pour afficher l'e-mail d'un compte auteur généré :

```powershell
php artisan tinker --execute="echo App\Models\User::where('role', 'author')->value('email');"
```

Vous pouvez aussi créer un nouveau compte auteur directement depuis `/inscription`.

## API

Toutes les requêtes API doivent inclure l'en-tête `Accept: application/json`.

### Endpoints

| Méthode | URI | Nom | Action | Accès |
|---|---|---|---|---|
| GET | `/api/posts` | `api.posts.index` | `Api\PostController@index` | Public (`?per_page=`, `?category=`, `?tag=`) |
| GET | `/api/posts/{post}` | `api.posts.show` | `Api\PostController@show` | Public (publié) / Auteur ou Admin (brouillon) |
| GET | `/api/categories` | `api.categories.index` | `Api\CategoryController@index` | Public |
| GET | `/api/categories/{category}` | `api.categories.show` | `Api\CategoryController@show` | Public |
| GET | `/api/tags` | `api.tags.index` | `Api\TagController@index` | Public |
| GET | `/api/tags/{tag}` | `api.tags.show` | `Api\TagController@show` | Public |
| POST | `/api/login` | `api.login` | `Api\AuthController@login` | Public |
| GET | `/api/user` | — | Closure | `auth:sanctum` |
| POST | `/api/logout` | `api.logout` | `Api\AuthController@logout` | `auth:sanctum` |
| POST | `/api/posts` | `api.posts.store` | `Api\PostController@store` | `auth:sanctum` |
| PUT/PATCH | `/api/posts/{post}` | `api.posts.update` | `Api\PostController@update` | `auth:sanctum` + `PostPolicy` |
| DELETE | `/api/posts/{post}` | `api.posts.destroy` | `Api\PostController@destroy` | `auth:sanctum` + `PostPolicy` |

### Authentification par jeton

1. Envoyez une requête `POST /api/login` avec un corps JSON contenant `email` et `password`.
2. En cas de succès, l'API renvoie `201 Created` avec un objet JSON contenant `token` et `token_type: "Bearer"`. Ce jeton n'est affiché qu'une seule fois (seule son empreinte est stockée dans `personal_access_tokens`).
3. Pour les routes protégées, passez le jeton dans l'en-tête HTTP :
   ```text
   Authorization: Bearer VOTRE_JETON
   ```
4. Pour révoquer le jeton utilisé par la requête courante, appelez `POST /api/logout` avec ce même jeton (`204 No Content`). Les éventuels autres jetons du compte restent valides.

### Codes d'erreur

| Code HTTP | Signification | Exemple de déclenchement |
|---|---|---|
| `401 Unauthorized` | Jeton absent, invalide ou révoqué | Appel à `POST /api/posts`, `GET /api/user` ou `POST /api/logout` sans jeton valide (`{"message": "Unauthenticated."}`) |
| `403 Forbidden` | Action interdite par la politique d'accès (`PostPolicy`) | Lecture d'un brouillon tiers ou modification/suppression d'un article appartenant à un autre auteur (`{"message": "This action is unauthorized."}`) |
| `404 Not Found` | Ressource introuvable | Identifiant inexistant sur `/api/posts/{post}`, `/api/categories/{category}` ou `/api/tags/{tag}` |
| `422 Unprocessable Entity` | Erreur de validation (messages en français) | Paramètre invalide (`?category=inexistante`), identifiants incorrects ou champ manquant/dupliqué lors d'un `POST`/`PUT` |

### Exemple curl.exe

```powershell
curl.exe -X POST -H "Accept: application/json" -H "Authorization: Bearer VOTRE_JETON" http://localhost:8000/api/logout
```

Remplacez `VOTRE_JETON` par un jeton obtenu via `POST /api/login` : la commande ne retourne aucun corps en cas de succès (`204 No Content`).

## Captures d'écran

### Accueil avec le layout

![Page d'accueil avec le layout](screenshots/s03-accueil.png)

### Liste des articles

![Liste des articles](screenshots/s03-articles.png)

### Détail d'un article

![Détail d'un article](screenshots/s03-article.png)

### Session 04

![Liste des articles](screenshots/s04-articles.png)

### Session 05

![Liste paginée des articles](screenshots/s05-articles.png)

![Formulaire avec erreurs de validation](screenshots/s05-formulaire.png)

### Session 06

![Formulaire de modification prérempli](screenshots/s06-modification.png)

![Confirmation de suppression](screenshots/s06-suppression.png)

### Session 07

![Liste des articles avec leur catégorie, leur auteur et leurs tags](screenshots/s07-liste-relations.png)

![Page d'un article avec ses tags et les articles de la même catégorie](screenshots/s07-detail-tags.png)

### Session 09

![Page d'un article avec le message flash « Article créé. »](screenshots/s09-message-flash.png)

![Page Article introuvable pour un identifiant inexistant](screenshots/s09-article-introuvable.png)

### Session 10

Back-office des catégories et des tags, messages de validation en français, pages 404 et 503 dans le layout du site.

![Formulaire de catégorie envoyé vide, avec les messages de validation en français](screenshots/s10-validation.png)

![Page 404 du site pour une adresse inconnue](screenshots/s10-404.png)

### Session 11

![Barre de navigation d'un utilisateur connecté, avec le message « Vous êtes connecté. »](screenshots/s11-connexion.png)

![Page 403 quand un auteur ouvre la modification de l'article d'un autre auteur](screenshots/s11-interdit.png)

### Session 12

![Page 403 « Réservé aux administrateurs. » pour un compte auteur sur /admin/tags](screenshots/s12-admin-interdit.png)

![Barre de navigation d'un compte auteur, sans les liens Catégories et Tags](screenshots/s12-menu-auteur.png)

### Session 13

![Postman : réponse JSON de GET /api/posts?per_page=2, avec data, links et meta](screenshots/s13-postman-liste.png)

![Postman : réponse 422 de GET /api/posts?per_page=500, avec le message en français](screenshots/s13-postman-422.png)

### Session 14

![Postman : POST /api/posts avec un jeton Bearer, onglet Body, réponse 201 Created](screenshots/s14-postman-201.png)

![Postman : PUT sur l'article d'un autre auteur, réponse 403](screenshots/s14-postman-403.png)

## Choix d'architecture

### Pourquoi les écritures de l'API passent par PostPolicy

Centraliser les permissions dans `PostPolicy` (appelée directement via `Gate::authorize` ou via `authorize()` dans `StorePostRequest` et `UpdatePostRequest`) garantit qu'une seule source de vérité contrôle qui peut voir un brouillon, créer, modifier ou supprimer un article. Si une règle évolue — par exemple autoriser un nouveau rôle ou restreindre une action —, le site web et l'API restent automatiquement alignés, sans risque de créer une brèche où l'API contournerait les droits vérifiés sur l'interface web. De plus, placer l'autorisation dans `authorize()` permet de rejeter une requête interdite en `403` avant même d'exécuter les règles de validation `422`.

### Pourquoi preventLazyLoading est activé

En environnement local et de test (`! app()->isProduction()`), `Model::preventLazyLoading()` transforme chaque chargement paresseux involontaire en exception immédiate. Lorsqu'une vue Blade ou une `JsonResource` accède à une relation dans une boucle sans chargement anticipé (`with()` / `load()`), cela provoque des requêtes SQL en cascade (problème N+1) qui passent souvent inaperçues sur un petit jeu de données. L'activer en développement force à déclarer explicitement les relations nécessaires dans les contrôleurs, tout en le laissant désactivé en production pour ne pas interrompre le service face à un oubli ponctuel.

### Pourquoi l'API utilise des jetons et non la session

Les routes du groupe `api` sont sans état (*stateless*) : elles ne maintiennent ni session serveur ni cookie CSRF, afin de pouvoir être consommées facilement par n'importe quel client HTTP (application mobile, script CLI, Postman ou front-end séparé). À chaque requête protégée, le client prouve son identité en présentant un jeton Bearer dans l'en-tête `Authorization`, que Sanctum compare via son empreinte en base. Cette approche permet aussi de révoquer un jeton précis via `/api/logout` (`currentAccessToken()->delete()`) sans déconnecter les autres appareils de l'utilisateur.
