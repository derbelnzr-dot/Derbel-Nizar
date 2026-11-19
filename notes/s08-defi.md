# Session 08 - Défi

La route posts.tag utilise {tag:slug} : oui
La page d'un tag n'affiche ni brouillon ni article d'un autre tag : oui
Les tags des cartes sont des liens : oui
L'accueil n'affiche que les tags qui ont au moins un article publié : oui
Les trois nouveaux tests passent et php artisan test est vert : oui

Pourquoi filtrer les tags vides après get() plutôt que d'afficher (0) ?
Un tag sans article publié n'a rien à faire dans une liste de tags « populaires » : afficher (0) donnerait l'impression qu'il est proposé alors qu'aucune page d'article ne lui correspond. Le comptage reste fait en base par withCount (une seule requête) ; on retire simplement les lignes inutiles de la collection. Cela évite aussi un HAVING sur l'alias posts_count, qui n'est pas accepté par tous les moteurs (notamment PostgreSQL).

Combien de requêtes ajoute la liste des tags populaires, et pourquoi pas une par tag ?
Une seule. withCount ajoute une sous-requête COUNT à la requête SELECT sur la table tags : la base calcule tous les compteurs en une fois et aucun article n'est chargé. Une requête par tag avec $tag->posts->count() chargerait les relations une à une, provoquerait autant d'allers-retours et déclencherait ici une LazyLoadingViolationException.
