# Session 11 - Défi

/mes-articles ne montre que mes articles, brouillons compris : oui
Un visiteur qui ouvre /mes-articles arrive sur /connexion : oui
Le cookie remember_web_ apparaît quand la case est cochée : oui
Les deux nouveaux tests passent et php artisan test est vert : oui

Pourquoi partir de $request->user()->posts() plutôt que de Post::where('user_id', $request->user()->id) ?
- `$request->user()->posts()` part de l'utilisateur authentifié et exprime directement la relation ; la contrainte d'appartenance est claire et moins sujette aux erreurs de requête manuelle.

Pourquoi la case remember ne doit-elle pas être dans le tableau passé à Auth::attempt() ?
- `Auth::attempt()` attend les credentials (`email`, `password`) pour l'authentification ; `remember` est une option de session/persistance passée en second argument, pas un champ d'identification.
