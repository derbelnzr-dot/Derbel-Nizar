# Session 14 - Défi

Connexion enregistre le jeton toute seule : oui / non
Créer un article répond 201 sans copier le jeton : oui / non
Le fichier exporté ne contient aucun jeton : oui

Le dépôt est public. Que risquez-vous si le fichier exporté contient un jeton, et comment l'annuler ?

Toute personne qui consulte le dépôt public récupère le jeton en clair et peut agir sur l'API avec les droits du compte associé (consulter ses brouillons, créer, modifier ou supprimer ses articles, voire gérer tout le contenu si le compte est administrateur). Pour annuler ce risque, il faut immédiatement révoquer le jeton côté serveur (appeler `POST /api/logout` avec ce jeton ou supprimer sa ligne dans `personal_access_tokens`), puis vider la variable `token` avant de réexporter la collection. Si le jeton a déjà été commité et poussé, la révocation côté base reste indispensable car l'historique Git public conserve les anciens commits.

Pourquoi les écritures de l'API passent-elles par les Form Requests et PostPolicy plutôt que par des règles écrites dans Api\PostController ?

Passer par `StorePostRequest`, `UpdatePostRequest` et `PostPolicy` garantit une source de vérité unique entre l'interface web et l'API. On évite de dupliquer les règles de validation, les messages d'erreur en français et les règles d'accès : toute évolution s'applique automatiquement aux deux canaux, et la méthode `authorize()` des Form Requests assure que le refus `403` est évalué avant la validation `422`.
